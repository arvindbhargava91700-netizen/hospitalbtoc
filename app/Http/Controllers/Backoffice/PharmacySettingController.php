<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\DoseDuration;
use App\Models\DoseInterval;
use App\Models\MedicineCategory;
use App\Models\MedicineDosage;
use App\Models\MedicineSupplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PharmacySettingController extends Controller
{
    private const VALID_TABS = [
        'categories',
        'suppliers',
        'dosages',
        'intervals',
        'durations',
    ];

    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'categories');
        if (! in_array($tab, self::VALID_TABS, true)) {
            $tab = 'categories';
        }

        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $categories = collect();
        $suppliers = collect();
        $dosages = collect();
        $intervals = collect();
        $durations = collect();
        $allCategories = MedicineCategory::orderBy('name')->get();

        switch ($tab) {
            case 'categories':
                $categories = MedicineCategory::query()
                    ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
                break;

            case 'suppliers':
                $suppliers = MedicineSupplier::query()
                    ->when($search !== '', function ($q) use ($search) {
                        $q->where('supplier_name', 'like', "%{$search}%")
                            ->orWhere('supplier_contact', 'like', "%{$search}%")
                            ->orWhere('contact_person_name', 'like', "%{$search}%")
                            ->orWhere('contact_person_phone', 'like', "%{$search}%")
                            ->orWhere('drug_license_number', 'like', "%{$search}%")
                            ->orWhere('address', 'like', "%{$search}%");
                    })
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
                break;

            case 'dosages':
                $dosages = MedicineDosage::with('category')
                    ->when($search !== '', function ($q) use ($search) {
                        $q->where('dosage', 'like', "%{$search}%")
                            ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
                    })
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
                break;

            case 'intervals':
                $intervals = DoseInterval::query()
                    ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
                break;

            case 'durations':
                $durations = DoseDuration::query()
                    ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orderBy('id')
                    ->paginate($perPage)
                    ->withQueryString();
                break;
        }

        return view('backoffice.settings.pharmacy', compact(
            'tab',
            'search',
            'perPage',
            'categories',
            'suppliers',
            'dosages',
            'intervals',
            'durations',
            'allCategories'
        ));
    }

    // Medicine Categories
    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:medicine_categories,name'],
        ]);

        MedicineCategory::create($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'categories'])
            ->with('success', 'Medicine category created successfully.');
    }

    public function updateCategory(Request $request, MedicineCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('medicine_categories', 'name')->ignore($category->id)],
        ]);

        $category->update($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'categories'])
            ->with('success', 'Medicine category updated successfully.');
    }

    public function destroyCategory(MedicineCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'categories'])
            ->with('success', 'Medicine category deleted successfully.');
    }

    // Suppliers
    public function storeSupplier(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:50'],
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'contact_person_phone' => ['nullable', 'string', 'max:50'],
            'drug_license_number' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        MedicineSupplier::create($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'suppliers'])
            ->with('success', 'Supplier created successfully.');
    }

    public function updateSupplier(Request $request, MedicineSupplier $supplier): RedirectResponse
    {
        $data = $request->validate([
            'supplier_name' => ['required', 'string', 'max:255'],
            'supplier_contact' => ['nullable', 'string', 'max:50'],
            'contact_person_name' => ['nullable', 'string', 'max:255'],
            'contact_person_phone' => ['nullable', 'string', 'max:50'],
            'drug_license_number' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $supplier->update($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'suppliers'])
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroySupplier(MedicineSupplier $supplier): RedirectResponse
    {
        $supplier->delete();

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'suppliers'])
            ->with('success', 'Supplier deleted successfully.');
    }

    // Medicine Dosages
    public function storeDosage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'dosage' => ['required', 'string', 'max:255'],
        ]);

        MedicineDosage::create($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'dosages'])
            ->with('success', 'Medicine dosage created successfully.');
    }

    public function updateDosage(Request $request, MedicineDosage $dosage): RedirectResponse
    {
        $data = $request->validate([
            'medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'dosage' => ['required', 'string', 'max:255'],
        ]);

        $dosage->update($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'dosages'])
            ->with('success', 'Medicine dosage updated successfully.');
    }

    public function destroyDosage(MedicineDosage $dosage): RedirectResponse
    {
        $dosage->delete();

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'dosages'])
            ->with('success', 'Medicine dosage deleted successfully.');
    }

    // Dose Intervals
    public function storeInterval(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:dose_intervals,name'],
        ]);

        DoseInterval::create($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'intervals'])
            ->with('success', 'Dose interval created successfully.');
    }

    public function updateInterval(Request $request, DoseInterval $interval): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('dose_intervals', 'name')->ignore($interval->id)],
        ]);

        $interval->update($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'intervals'])
            ->with('success', 'Dose interval updated successfully.');
    }

    public function destroyInterval(DoseInterval $interval): RedirectResponse
    {
        $interval->delete();

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'intervals'])
            ->with('success', 'Dose interval deleted successfully.');
    }

    // Dose Durations
    public function storeDuration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:dose_durations,name'],
        ]);

        DoseDuration::create($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'durations'])
            ->with('success', 'Dose duration created successfully.');
    }

    public function updateDuration(Request $request, DoseDuration $duration): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('dose_durations', 'name')->ignore($duration->id)],
        ]);

        $duration->update($data);

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'durations'])
            ->with('success', 'Dose duration updated successfully.');
    }

    public function destroyDuration(DoseDuration $duration): RedirectResponse
    {
        $duration->delete();

        return redirect()->route('backoffice.settings.pharmacy', ['tab' => 'durations'])
            ->with('success', 'Dose duration deleted successfully.');
    }
}
