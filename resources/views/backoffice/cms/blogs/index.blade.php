@extends('backoffice.layouts.app')

@section('title', 'Blogs - Max Cure Hospital Backoffice')

@section('content')
  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-end align-items-center">
      <a href="{{ route('backoffice.cms.blogs.create') }}" class="btn btn-primary btn-sm shadow-sm">
        + Add Blog Post
      </a>
    </div>
    <div class="card-body">
      <form method="GET" action="{{ route('backoffice.cms.blogs.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-auto d-flex align-items-center">
          <span class="me-2 small text-muted">Show</span>
          <select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            @foreach ([10, 25, 50] as $size)
              <option value="{{ $size }}" {{ (int) request('per_page', 10) === $size ? 'selected' : '' }}>{{ $size }}</option>
            @endforeach
          </select>
          <span class="ms-2 small text-muted">entries</span>
        </div>

        <div class="col-md-auto ms-md-auto d-flex flex-wrap align-items-center gap-2">
          <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search blog..." style="width: 200px;">

          <select name="status" class="form-select form-select-sm" style="width: 120px;">
            <option value="">All Status</option>
            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
          </select>

          <button type="submit" class="btn btn-primary btn-sm">
            <i class="ri-filter-3-line me-1"></i> Filter
          </button>
          <a href="{{ route('backoffice.cms.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
            Clear
          </a>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0" style="font-size: 0.875rem;">
          <thead>
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Title</th>
              <th>Category</th>
              <th>Author</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($blogs as $blog)
              <tr>
                <td>#{{ str_pad($blog->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td>
                  <img src="{{ asset($blog->image ?: 'img/blog-1.jpg') }}" alt="{{ $blog->title }}" style="width: 64px; height: 42px; object-fit: cover; border-radius: 6px;">
                </td>
                <td class="fw-bold text-dark">{{ \Illuminate\Support\Str::limit($blog->title, 50) }}</td>
                <td>{{ $blog->category ?: '—' }}</td>
                <td>{{ $blog->author ?: '—' }}</td>
                <td>
                  @if ($blog->is_active)
                    <span class="badge bg-success rounded-pill px-2 py-1">Active</span>
                  @else
                    <span class="badge bg-danger rounded-pill px-2 py-1">Inactive</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('backoffice.cms.blogs.edit', $blog) }}" class="btn btn-primary btn-sm py-1 px-2">Edit</a>
                  <form method="POST" action="{{ route('backoffice.cms.blogs.destroy', $blog) }}" class="d-inline" onsubmit="return confirm('Delete this blog post?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center text-muted py-4">No blog posts found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="d-flex flex-wrap justify-content-between align-items-center mt-3">
        <div class="small text-muted">
          Showing {{ $blogs->firstItem() ?? 0 }} to {{ $blogs->lastItem() ?? 0 }} of {{ $blogs->total() }} entries
        </div>
        <div>
          {{ $blogs->links('pagination::bootstrap-4') }}
        </div>
      </div>
    </div>
  </div>
@endsection
