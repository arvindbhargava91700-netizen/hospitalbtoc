<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicinePurchaseItem;
use App\Models\PharmacyBill;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PharmacyBillController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $bills = PharmacyBill::with('items.medicine')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('bill_no', 'like', "%{$search}%")
                    ->orWhere('case_id', 'like', "%{$search}%")
                    ->orWhere('patient_name', 'like', "%{$search}%")
                    ->orWhere('doctor_name', 'like', "%{$search}%");
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('backoffice.pharmacy.index', compact('bills', 'search', 'perPage'));
    }

    public function create(): View
    {
        $nextId = (PharmacyBill::max('id') ?? 0) + 1;
        $nextBillNo = 'BILL-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

        $categories = MedicineCategory::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get(['id', 'name', 'medicine_category_id', 'tax', 'available_qty']);
        $batches = MedicinePurchaseItem::orderByDesc('id')->get([
            'id',
            'medicine_id',
            'batch_no',
            'expiry_date',
            'sale_price',
            'tax_percent',
            'quantity',
        ])->map(fn ($b) => [
            'medicine_id' => $b->medicine_id,
            'batch_no' => $b->batch_no,
            'expiry_date' => $b->expiry_date?->format('Y-m-d'),
            'sale_price' => (float) $b->sale_price,
            'tax_percent' => (float) $b->tax_percent,
        ]);

        $doctors = Doctor::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $patients = User::where('role', 'patient')->orderBy('name')->pluck('name');

        return view('backoffice.pharmacy.bills-create', compact(
            'nextBillNo',
            'categories',
            'medicines',
            'batches',
            'doctors',
            'patients'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_name' => ['required', 'string', 'max:255'],
            'case_id' => ['nullable', 'string', 'max:100'],
            'prescription_no' => ['nullable', 'string', 'max:100'],
            'bill_date' => ['required', 'date'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_mode' => ['required', 'string', 'max:50'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'note' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.batch_no' => ['required', 'string', 'max:100'],
            'items.*.expiry_date' => ['nullable', 'date'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.sale_price' => ['required', 'numeric', 'min:0'],
            'items.*.tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            // Check available stock across all rows (grouped by medicine_id)
            $requestedByMedicine = [];
            foreach ($validated['items'] as $idx => $item) {
                $medId = (int) $item['medicine_id'];
                $requestedByMedicine[$medId] = ($requestedByMedicine[$medId] ?? 0) + (int) $item['quantity'];
            }

            $stockErrors = [];
            $lockedMedicines = Medicine::whereIn('id', array_keys($requestedByMedicine))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($requestedByMedicine as $medId => $totalRequested) {
                $medicine = $lockedMedicines->get($medId);
                $available = (int) ($medicine?->available_qty ?? 0);
                if (! $medicine || $available < $totalRequested) {
                    $name = $medicine?->name ?? 'Selected medicine';
                    $stockErrors['items'][] = "Insufficient stock for {$name}. Available Qty: {$available}, Requested Qty: {$totalRequested}.";
                }
            }

            if (! empty($stockErrors)) {
                throw ValidationException::withMessages($stockErrors);
            }

            $totalAmount = 0;
            $taxAmount = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['sale_price'];
                $taxPct = (float) ($item['tax_percent'] ?? 0);
                $lineAmount = round($qty * $price, 2);
                $lineTax = round(($lineAmount * $taxPct) / 100, 2);

                $totalAmount += $lineAmount;
                $taxAmount += $lineTax;

                $preparedItems[] = [
                    'medicine_category_id' => $item['medicine_category_id'],
                    'medicine_id' => $item['medicine_id'],
                    'batch_no' => $item['batch_no'],
                    'expiry_date' => $item['expiry_date'] ?? null,
                    'quantity' => $qty,
                    'sale_price' => $price,
                    'tax_percent' => $taxPct,
                    'amount' => $lineAmount,
                ];
            }

            $discountPct = (float) ($validated['discount_percent'] ?? 0);
            $discountAmount = round(($totalAmount * $discountPct) / 100, 2);
            $netAmount = round($totalAmount - $discountAmount + $taxAmount, 2);
            $paidAmount = round((float) $validated['paid_amount'], 2);
            $balanceAmount = round(max(0, $netAmount - $paidAmount), 2);

            $nextId = (PharmacyBill::max('id') ?? 0) + 1;
            $billNo = 'BILL-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

            $doctorName = $validated['doctor_name'] ?? null;
            if (! $doctorName && ! empty($validated['doctor_id'])) {
                $doctorName = Doctor::find($validated['doctor_id'])?->name;
            }

            $bill = PharmacyBill::create([
                'bill_no' => $billNo,
                'case_id' => $validated['case_id'] ?? null,
                'prescription_no' => $validated['prescription_no'] ?? null,
                'patient_name' => $validated['patient_name'],
                'doctor_id' => $validated['doctor_id'] ?? null,
                'doctor_name' => $doctorName,
                'bill_date' => $validated['bill_date'],
                'total_amount' => $totalAmount,
                'discount_percent' => $discountPct,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'net_amount' => $netAmount,
                'payment_mode' => $validated['payment_mode'],
                'paid_amount' => $paidAmount,
                'balance_amount' => $balanceAmount,
                'note' => $validated['note'] ?? null,
            ]);

            foreach ($preparedItems as $itemData) {
                $bill->items()->create($itemData);
                Medicine::where('id', $itemData['medicine_id'])->decrement('available_qty', $itemData['quantity']);
            }
        });

        return redirect()->route('backoffice.pharmacy.index')
            ->with('success', 'Pharmacy bill generated and stock updated successfully.');
    }

    public function destroy(PharmacyBill $bill): RedirectResponse
    {
        DB::transaction(function () use ($bill) {
            foreach ($bill->items as $item) {
                Medicine::where('id', $item->medicine_id)->increment('available_qty', $item->quantity);
            }
            $bill->delete();
        });

        return redirect()->route('backoffice.pharmacy.index')
            ->with('success', 'Pharmacy bill deleted and stock restored.');
    }

    public function payDue(Request $request, PharmacyBill $bill): RedirectResponse
    {
        $maxDue = round((float) $bill->balance_amount, 2);

        if ($maxDue <= 0) {
            return redirect()->route('backoffice.pharmacy.index')
                ->with('success', "No due amount pending for {$bill->bill_no}.");
        }

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . $maxDue],
            'payment_mode' => ['required', 'string', 'max:50'],
        ]);

        DB::transaction(function () use ($bill, $validated) {
            $lockedBill = PharmacyBill::where('id', $bill->id)->lockForUpdate()->firstOrFail();
            $payAmount = round((float) $validated['amount'], 2);
            $newPaid = round((float) $lockedBill->paid_amount + $payAmount, 2);
            $newBalance = round(max(0, (float) $lockedBill->net_amount - $newPaid), 2);

            $lockedBill->update([
                'paid_amount' => $newPaid,
                'balance_amount' => $newBalance,
                'payment_mode' => $validated['payment_mode'],
            ]);
        });

        return redirect()->route('backoffice.pharmacy.index')
            ->with('success', 'Payment of ₹' . number_format((float) $validated['amount'], 2) . " recorded for {$bill->bill_no}.");
    }

    public function lookupPrescription(Request $request): JsonResponse
    {
        $rxNo = trim((string) $request->query('prescription_no', ''));
        if ($rxNo === '') {
            return response()->json(['message' => 'Please enter a Prescription No.'], 422);
        }

        $prescription = Prescription::with(['appointment', 'doctor', 'items.medicine'])
            ->where('prescription_no', $rxNo)
            ->first();

        if (! $prescription) {
            return response()->json(['message' => "Prescription '{$rxNo}' not found."], 404);
        }

        $items = $prescription->items->map(function ($item) {
            $medicine = $item->medicine ?: Medicine::where('name', $item->medicine_name)->first();

            return [
                'medicine_id' => $medicine?->id,
                'medicine_category_id' => $medicine?->medicine_category_id,
                'medicine_name' => $medicine?->name ?? $item->medicine_name,
                'available_qty' => (int) ($medicine?->available_qty ?? 0),
                'tax' => (float) ($medicine?->tax ?? 0),
            ];
        })->values();

        return response()->json([
            'prescription_no' => $prescription->prescription_no,
            'patient_name' => $prescription->appointment?->patient_name ?? '',
            'doctor_id' => $prescription->doctor_id ?? $prescription->appointment?->doctor_id,
            'doctor_name' => $prescription->doctor?->name ?? ($prescription->appointment?->doctor_name ?? ''),
            'notes' => $prescription->notes ?? '',
            'items' => $items,
        ]);
    }

    public function receipt(PharmacyBill $bill): View
    {
        $bill->load(['items.medicine', 'items.category', 'doctor']);
        $patient = User::where('role', 'patient')
            ->where('name', $bill->patient_name)
            ->first();

        return view('backoffice.pharmacy.receipt', compact('bill', 'patient'));
    }

    public function storePatient(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:0', 'max:150'],
            'gender' => ['nullable', 'in:Male,Female,Other'],
            'phone' => ['nullable', 'string', 'max:50', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
        ]);

        $patient = User::create([
            'name' => $validated['name'],
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'phone' => $validated['phone'] ?: null,
            'email' => $validated['email'] ?: null,
            'role' => 'patient',
            'password' => Str::random(16),
        ]);

        return response()->json([
            'message' => 'Patient added successfully.',
            'patient' => [
                'id' => $patient->id,
                'name' => $patient->name,
                'age' => $patient->age,
                'gender' => $patient->gender,
                'phone' => $patient->phone,
                'email' => $patient->email,
                'role' => $patient->role,
            ],
        ], 201);
    }
}
