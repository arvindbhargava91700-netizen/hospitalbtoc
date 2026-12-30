<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use App\Models\MedicinePurchase;
use App\Models\MedicineSupplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class MedicinePurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $purchases = MedicinePurchase::with('supplier', 'items.medicine')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('purchase_no', 'like', "%{$search}%")
                    ->orWhere('bill_no', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($sq) => $sq->where('supplier_name', 'like', "%{$search}%"));
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('backoffice.pharmacy.purchases', compact('purchases', 'search', 'perPage'));
    }

    public function create(): View
    {
        $nextId = (MedicinePurchase::max('id') ?? 0) + 1;
        $nextBillNo = 'PBILL-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
        $categories = MedicineCategory::orderBy('name')->get();
        $medicines = Medicine::orderBy('name')->get(['id', 'name', 'medicine_category_id', 'tax', 'unit_packing']);
        $suppliers = MedicineSupplier::orderBy('supplier_name')->get();

        return view('backoffice.pharmacy.purchases-create', compact('nextBillNo', 'categories', 'medicines', 'suppliers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'medicine_supplier_id' => ['required', 'exists:medicine_suppliers,id'],
            'bill_no' => ['nullable', 'string', 'max:100'],
            'purchase_date' => ['required', 'date'],
            'discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'payment_mode' => ['required', 'string', 'max:50'],
            'payment_note' => ['nullable', 'string', 'max:2000'],
            'note' => ['nullable', 'string', 'max:2000'],
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:4096'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.batch_no' => ['required', 'string', 'max:100'],
            'items.*.expiry_date' => ['required', 'date'],
            'items.*.mrp' => ['required', 'numeric', 'min:0'],
            'items.*.batch_amount' => ['nullable', 'numeric', 'min:0'],
            'items.*.sale_price' => ['required', 'numeric', 'min:0'],
            'items.*.packing_qty' => ['nullable', 'string', 'max:100'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.purchase_price' => ['required', 'numeric', 'min:0'],
            'items.*.tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $dir = public_path('uploads/pharmacy_purchases');
            if (! File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            $file = $request->file('document');
            $filename = uniqid('pur_') . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);
            $documentPath = 'uploads/pharmacy_purchases/' . $filename;
        }

        DB::transaction(function () use ($validated, $documentPath) {
            $totalAmount = 0;
            $taxAmount = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['purchase_price'];
                $taxPct = (float) ($item['tax_percent'] ?? 0);
                $lineAmount = round($qty * $price, 2);
                $lineTax = round(($lineAmount * $taxPct) / 100, 2);

                $totalAmount += $lineAmount;
                $taxAmount += $lineTax;

                $preparedItems[] = [
                    'medicine_category_id' => $item['medicine_category_id'],
                    'medicine_id' => $item['medicine_id'],
                    'batch_no' => $item['batch_no'],
                    'expiry_date' => $item['expiry_date'],
                    'mrp' => $item['mrp'],
                    'batch_amount' => $item['batch_amount'] ?? null,
                    'sale_price' => $item['sale_price'],
                    'packing_qty' => $item['packing_qty'] ?? null,
                    'quantity' => $qty,
                    'purchase_price' => $price,
                    'tax_percent' => $taxPct,
                    'amount' => $lineAmount,
                ];
            }

            $discountPct = (float) ($validated['discount_percent'] ?? 0);
            $discountAmount = round(($totalAmount * $discountPct) / 100, 2);
            $netAmount = round($totalAmount - $discountAmount + $taxAmount, 2);

            $nextId = (MedicinePurchase::max('id') ?? 0) + 1;
            $purchaseNo = 'PUR-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
            $billNo = 'PBILL-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

            $purchase = MedicinePurchase::create([
                'purchase_no' => $purchaseNo,
                'bill_no' => $billNo,
                'medicine_supplier_id' => $validated['medicine_supplier_id'] ?? null,
                'purchase_date' => $validated['purchase_date'],
                'total_amount' => $totalAmount,
                'discount_percent' => $discountPct,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'net_amount' => $netAmount,
                'payment_mode' => $validated['payment_mode'],
                'payment_amount' => $netAmount,
                'payment_note' => $validated['payment_note'] ?? null,
                'note' => $validated['note'] ?? null,
                'document' => $documentPath,
            ]);

            foreach ($preparedItems as $itemData) {
                $purchase->items()->create($itemData);
                Medicine::where('id', $itemData['medicine_id'])->increment('available_qty', $itemData['quantity']);
            }
        });

        return redirect()->route('backoffice.pharmacy.purchases')
            ->with('success', 'Medicine purchase saved and stock updated successfully.');
    }

    public function destroy(MedicinePurchase $purchase): RedirectResponse
    {
        DB::transaction(function () use ($purchase) {
            foreach ($purchase->items as $item) {
                $medicine = Medicine::find($item->medicine_id);
                if ($medicine) {
                    $newQty = max(0, $medicine->available_qty - $item->quantity);
                    $medicine->update(['available_qty' => $newQty]);
                }
            }

            if ($purchase->document && File::exists(public_path($purchase->document))) {
                File::delete(public_path($purchase->document));
            }

            $purchase->delete();
        });

        return redirect()->route('backoffice.pharmacy.purchases')
            ->with('success', 'Medicine purchase deleted and stock adjusted.');
    }
}
