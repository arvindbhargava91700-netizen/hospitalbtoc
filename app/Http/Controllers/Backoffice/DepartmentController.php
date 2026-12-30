<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $perPage = (int) $request->input('per_page', 10);
        $departments = $query->paginate(in_array($perPage, [10, 25, 50]) ? $perPage : 10)->withQueryString();

        return view('backoffice.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('backoffice.departments.form', ['department' => new Department(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/departments'), $filename);
            $data['image'] = 'uploads/departments/' . $filename;
        }

        Department::create($data);

        return redirect()->route('backoffice.departments.index')->with('success', 'Department added successfully.');
    }

    public function show(Department $department)
    {
        return view('backoffice.departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        return view('backoffice.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $file->move(public_path('uploads/departments'), $filename);
            $data['image'] = 'uploads/departments/' . $filename;
        }

        $department->update($data);

        return redirect()->route('backoffice.departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('backoffice.departments.index')->with('success', 'Department deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
