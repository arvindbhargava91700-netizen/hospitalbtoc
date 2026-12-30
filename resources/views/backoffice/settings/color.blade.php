@extends('backoffice.layouts.app')

@section('title', 'Color Setting - Max Cure Hospital Backoffice')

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
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
      <h5 class="card-title mb-1 fw-bold">Theme Color Settings</h5>
      <p class="text-muted small mb-0">Choose your website primary and secondary colors. Changes apply across the entire frontend.</p>
    </div>

    <div class="card-body p-4">
      <form id="colorSettingForm" method="POST" action="{{ route('backoffice.settings.color.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-4">
          <div class="col-md-6">
            <label for="primary_color" class="form-label fw-semibold">Primary Color</label>
            <div class="d-flex align-items-center gap-3">
              <input type="color" id="primary_color_picker" value="{{ old('primary_color', $setting->primary_color ?? '#13c5dd') }}" class="form-control form-control-color" style="width: 60px; height: 42px;">
              <input type="text" id="primary_color" name="primary_color" value="{{ old('primary_color', $setting->primary_color ?? '#13c5dd') }}" class="form-control" placeholder="#13c5dd" required>
            </div>
          </div>

          <div class="col-md-6">
            <label for="secondary_color" class="form-label fw-semibold">Secondary / Dark Color</label>
            <div class="d-flex align-items-center gap-3">
              <input type="color" id="secondary_color_picker" value="{{ old('secondary_color', $setting->secondary_color ?? '#1d2a4d') }}" class="form-control form-control-color" style="width: 60px; height: 42px;">
              <input type="text" id="secondary_color" name="secondary_color" value="{{ old('secondary_color', $setting->secondary_color ?? '#1d2a4d') }}" class="form-control" placeholder="#1d2a4d" required>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold d-block">Quick Presets</label>
            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn btn-sm btn-outline-secondary preset-btn" data-primary="#13c5dd" data-secondary="#1d2a4d">
                <span class="d-inline-block rounded-circle me-1" style="width: 12px; height: 12px; background: #13c5dd;"></span> Default Cyan
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary preset-btn" data-primary="#0d9488" data-secondary="#134e4a">
                <span class="d-inline-block rounded-circle me-1" style="width: 12px; height: 12px; background: #0d9488;"></span> Medical Teal
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary preset-btn" data-primary="#2563eb" data-secondary="#1e3a8a">
                <span class="d-inline-block rounded-circle me-1" style="width: 12px; height: 12px; background: #2563eb;"></span> Royal Blue
              </button>
              <button type="button" class="btn btn-sm btn-outline-secondary preset-btn" data-primary="#e12454" data-secondary="#223a66">
                <span class="d-inline-block rounded-circle me-1" style="width: 12px; height: 12px; background: #e12454;"></span> Crimson &amp; Navy
              </button>
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="colorSubmitBtn" class="btn btn-primary px-4">
            <span id="colorSubmitText">Save Colors</span>
            <span id="colorSubmitSpinner" class="d-none">
              <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              Saving...
            </span>
          </button>
        </div>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  function syncColor(pickerId, textId) {
    var picker = document.getElementById(pickerId);
    var text = document.getElementById(textId);
    picker?.addEventListener('input', function () { text.value = this.value; });
    text?.addEventListener('input', function () {
      if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) picker.value = this.value;
    });
  }
  syncColor('primary_color_picker', 'primary_color');
  syncColor('secondary_color_picker', 'secondary_color');

  document.querySelectorAll('.preset-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var p = this.dataset.primary;
      var s = this.dataset.secondary;
      document.getElementById('primary_color').value = p;
      document.getElementById('primary_color_picker').value = p;
      document.getElementById('secondary_color').value = s;
      document.getElementById('secondary_color_picker').value = s;
    });
  });

  document.getElementById('colorSettingForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('colorSubmitBtn');
    btn.disabled = true;
    document.getElementById('colorSubmitText').classList.add('d-none');
    document.getElementById('colorSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
