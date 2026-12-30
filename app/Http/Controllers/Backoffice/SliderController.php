<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function index(Request $request)
    {
        $query = Slider::query()->latest();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('subtitle', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $perPage = (int) $request->input('per_page', 10);
        $sliders = $query->paginate(in_array($perPage, [10, 25, 50]) ? $perPage : 10)->withQueryString();

        return view('backoffice.cms.sliders.index', compact('sliders'));
    }

    public function create()
    {
        return view('backoffice.cms.sliders.form', ['slider' => new Slider(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'slider_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sliders'), $filename);
            $data['image'] = 'uploads/sliders/' . $filename;
        }

        Slider::create($data);

        return redirect()->route('backoffice.cms.sliders.index')->with('success', 'Slider added successfully.');
    }

    public function edit(Slider $slider)
    {
        return view('backoffice.cms.sliders.form', compact('slider'));
    }

    public function update(Request $request, Slider $slider)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'slider_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sliders'), $filename);
            $data['image'] = 'uploads/sliders/' . $filename;
        }

        $slider->update($data);

        return redirect()->route('backoffice.cms.sliders.index')->with('success', 'Slider updated successfully.');
    }

    public function destroy(Slider $slider)
    {
        $slider->delete();

        return redirect()->route('backoffice.cms.sliders.index')->with('success', 'Slider deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'subtitle' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
