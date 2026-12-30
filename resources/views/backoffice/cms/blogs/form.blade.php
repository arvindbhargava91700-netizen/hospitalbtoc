@extends('backoffice.layouts.app')

@section('title', ($blog->exists ? 'Edit Blog' : 'Add Blog') . ' - Max Cure Hospital Backoffice')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet" />
<style>
  .upload-box {
    border: 2px dashed #b2dfdb;
    background: #eefaf9;
    border-radius: 8px;
    padding: 28px 20px;
    text-align: center;
    cursor: pointer;
    max-width: 260px;
  }
</style>
@endpush

@section('content')
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h5 class="card-title mb-1 fw-bold">{{ $blog->exists ? 'Edit Blog Post' : 'Add Blog Post' }}</h5>
        <p class="text-muted small mb-0">Publish health articles and hospital news.</p>
      </div>
      <a href="{{ route('backoffice.cms.blogs.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Back to Blogs
      </a>
    </div>

    <div class="card-body p-4">
      <form
        id="blogForm"
        method="POST"
        action="{{ $blog->exists ? route('backoffice.cms.blogs.update', $blog) : route('backoffice.cms.blogs.store') }}"
        enctype="multipart/form-data"
      >
        @csrf
        @if ($blog->exists)
          @method('PUT')
        @endif

        <div class="row g-3">
          <div class="col-md-12">
            <label for="title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $blog->title) }}" class="form-control" placeholder="Enter blog title" required>
          </div>

          <div class="col-md-6">
            <label for="category" class="form-label fw-semibold">Category</label>
            <input type="text" id="category" name="category" value="{{ old('category', $blog->category) }}" class="form-control" placeholder="e.g. General Medicine, Health Tips">
          </div>

          <div class="col-md-6">
            <label for="author" class="form-label fw-semibold">Author</label>
            <input type="text" id="author" name="author" value="{{ old('author', $blog->author ?? auth('admin')->user()->name ?? 'Max Cure Hospital') }}" class="form-control" placeholder="e.g. Dr Manisha Sachan">
          </div>

          <div class="col-md-12">
            <label for="content" class="form-label fw-semibold">Content</label>
            <div id="blogEditor" style="height: 220px; background: #fff;">{!! old('content', $blog->content) !!}</div>
            <textarea id="content" name="content" class="d-none">{{ old('content', $blog->content) }}</textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold d-block">Featured Image</label>
            <div class="d-flex align-items-center gap-4 flex-wrap">
              <label for="image" class="upload-box mb-0">
                <i class="ri-upload-cloud-2-line d-block mb-2" style="font-size: 1.8rem; color: #0d9488;"></i>
                <span class="small text-dark">Click here to upload image.</span>
                <input type="file" id="image" name="image" class="d-none" accept="image/*">
              </label>
              <div id="blogPreviewWrap" class="{{ $blog->image ? '' : 'd-none' }}">
                <img id="blogPreview" src="{{ $blog->image ? asset($blog->image) : '' }}" alt="Preview" style="height: 100px; width: 150px; object-fit: cover; border-radius: 10px; border: 2px solid #0d9488;">
              </div>
            </div>
          </div>

          <div class="col-md-6 d-flex align-items-center">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1" {{ old('is_active', $blog->is_active) ? 'checked' : '' }}>
              <label class="form-check-label fw-semibold" for="is_active">Active (Visible on Website)</label>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
          <a href="{{ route('backoffice.cms.blogs.index') }}" class="btn btn-outline-secondary">Cancel</a>
          <button type="submit" id="blogSubmitBtn" class="btn btn-primary px-4">
            <span id="blogSubmitText">{{ $blog->exists ? 'Update Blog' : 'Publish Blog' }}</span>
            <span id="blogSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ $blog->exists ? 'Updating...' : 'Publishing...' }}
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
  var quill = new Quill('#blogEditor', {
    theme: 'snow',
    placeholder: 'Write blog article here...',
    modules: {
      toolbar: [
        [{ header: [1, 2, 3, false] }],
        ['bold', 'italic', 'underline'],
        ['link', { list: 'ordered' }, { list: 'bullet' }],
        ['clean']
      ]
    }
  });
  quill.on('text-change', function () {
    document.getElementById('content').value = quill.root.innerHTML;
  });

  document.getElementById('image')?.addEventListener('change', function (e) {
    var file = e.target.files[0];
    if (file) {
      var reader = new FileReader();
      reader.onload = function (ev) {
        document.getElementById('blogPreview').src = ev.target.result;
        document.getElementById('blogPreviewWrap').classList.remove('d-none');
      };
      reader.readAsDataURL(file);
    }
  });

  document.getElementById('blogForm')?.addEventListener('submit', function () {
    document.getElementById('content').value = quill.root.innerHTML;
    var btn = document.getElementById('blogSubmitBtn');
    btn.disabled = true;
    document.getElementById('blogSubmitText').classList.add('d-none');
    document.getElementById('blogSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
