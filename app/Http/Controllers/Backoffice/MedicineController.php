<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = (int) $request->query('per_page', 10);
        if (! in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $medicines = Medicine::with('category')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%")
                    ->orWhere('group', 'like', "%{$search}%")
                    ->orWhere('unit', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        $categories = MedicineCategory::orderBy('name')->get();

        return view('backoffice.pharmacy.medicines', compact('medicines', 'categories', 'search', 'perPage'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'company' => ['required', 'string', 'max:255'],
            'composition' => ['required', 'string', 'max:255'],
            'group' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:100'],
            'min_level' => ['nullable', 'string', 'max:100'],
            'reorder_level' => ['nullable', 'string', 'max:100'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'unit_packing' => ['required', 'string', 'max:100'],
            'vat_account' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        Medicine::create($data);

        return redirect()->route('backoffice.pharmacy.medicines')
            ->with('success', 'Medicine added successfully.');
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'medicine_category_id' => ['required', 'exists:medicine_categories,id'],
            'company' => ['required', 'string', 'max:255'],
            'composition' => ['required', 'string', 'max:255'],
            'group' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:100'],
            'min_level' => ['nullable', 'string', 'max:100'],
            'reorder_level' => ['nullable', 'string', 'max:100'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'unit_packing' => ['required', 'string', 'max:100'],
            'vat_account' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $this->deletePhoto($medicine->photo);
            $data['photo'] = $this->uploadPhoto($request->file('photo'));
        }

        $medicine->update($data);

        return redirect()->route('backoffice.pharmacy.medicines')
            ->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $this->deletePhoto($medicine->photo);
        $medicine->delete();

        return redirect()->route('backoffice.pharmacy.medicines')
            ->with('success', 'Medicine deleted successfully.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:medicines,id'],
        ]);

        $medicines = Medicine::whereIn('id', $validated['ids'])->get();
        foreach ($medicines as $medicine) {
            $this->deletePhoto($medicine->photo);
            $medicine->delete();
        }

        return redirect()->route('backoffice.pharmacy.medicines')
            ->with('success', count($validated['ids']) . ' medicine(s) deleted successfully.');
    }

    private function uploadPhoto($file): string
    {
        $directory = public_path('uploads/medicines');
        if (! File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $filename = uniqid('med_') . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);

        return 'uploads/medicines/' . $filename;
    }

    private function deletePhoto(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }
}
