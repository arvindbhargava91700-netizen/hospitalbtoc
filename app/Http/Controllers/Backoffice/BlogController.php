<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::query()->latest();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        $perPage = (int) $request->input('per_page', 10);
        $blogs = $query->paginate(in_array($perPage, [10, 25, 50]) ? $perPage : 10)->withQueryString();

        return view('backoffice.cms.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('backoffice.cms.blogs.form', ['blog' => new Blog(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'blog_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $filename);
            $data['image'] = 'uploads/blogs/' . $filename;
        }

        Blog::create($data);

        return redirect()->route('backoffice.cms.blogs.index')->with('success', 'Blog post added successfully.');
    }

    public function edit(Blog $blog)
    {
        return view('backoffice.cms.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'blog_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $filename);
            $data['image'] = 'uploads/blogs/' . $filename;
        }

        $blog->update($data);

        return redirect()->route('backoffice.cms.blogs.index')->with('success', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('backoffice.cms.blogs.index')->with('success', 'Blog post deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'author' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
