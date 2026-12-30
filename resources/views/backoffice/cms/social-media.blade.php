@extends('backoffice.layouts.app')

@section('title', 'Social Media Links - Max Cure Hospital Backoffice')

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
      <h5 class="card-title mb-1 fw-bold">Social Media Links</h5>
      <p class="text-muted small mb-0">Manage the social media links displayed in the floating sidebar and footer on the website. Leave a field blank to hide its icon.</p>
    </div>

    <div class="card-body p-4">
      <form id="socialMediaForm" method="POST" action="{{ route('backoffice.cms.social_media.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
          <div class="col-md-6">
            <label for="whatsapp_url" class="form-label fw-semibold">WhatsApp URL</label>
            <div class="input-group">
              <span class="input-group-text text-success"><i class="ri-whatsapp-line"></i></span>
              <input type="url" id="whatsapp_url" name="whatsapp_url" value="{{ old('whatsapp_url', $setting->whatsapp_url) }}" class="form-control" placeholder="https://wa.me/919305196507">
            </div>
          </div>

          <div class="col-md-6">
            <label for="facebook_url" class="form-label fw-semibold">Facebook URL</label>
            <div class="input-group">
              <span class="input-group-text text-primary"><i class="ri-facebook-circle-line"></i></span>
              <input type="url" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}" class="form-control" placeholder="https://facebook.com/maxcurehospital">
            </div>
          </div>

          <div class="col-md-6">
            <label for="youtube_url" class="form-label fw-semibold">YouTube URL</label>
            <div class="input-group">
              <span class="input-group-text text-danger"><i class="ri-youtube-line"></i></span>
              <input type="url" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $setting->youtube_url) }}" class="form-control" placeholder="https://youtube.com/@maxcurehospital">
            </div>
          </div>

          <div class="col-md-6">
            <label for="instagram_url" class="form-label fw-semibold">Instagram URL</label>
            <div class="input-group">
              <span class="input-group-text" style="color: #e1306c;"><i class="ri-instagram-line"></i></span>
              <input type="url" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}" class="form-control" placeholder="https://instagram.com/maxcurehospital">
            </div>
          </div>

          <div class="col-md-6">
            <label for="twitter_url" class="form-label fw-semibold">Twitter / X URL</label>
            <div class="input-group">
              <span class="input-group-text text-dark"><i class="ri-twitter-x-line"></i></span>
              <input type="url" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $setting->twitter_url) }}" class="form-control" placeholder="https://twitter.com/maxcurehospital">
            </div>
          </div>

          <div class="col-md-6">
            <label for="linkedin_url" class="form-label fw-semibold">LinkedIn URL</label>
            <div class="input-group">
              <span class="input-group-text" style="color: #0a66c2;"><i class="ri-linkedin-box-line"></i></span>
              <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $setting->linkedin_url) }}" class="form-control" placeholder="https://linkedin.com/company/maxcurehospital">
            </div>
          </div>
        </div>

        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
          <button type="submit" id="socialSubmitBtn" class="btn btn-primary px-4">
            <span id="socialSubmitText">Save Social Media Links</span>
            <span id="socialSubmitSpinner" class="d-none">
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
  document.getElementById('socialMediaForm')?.addEventListener('submit', function () {
    var btn = document.getElementById('socialSubmitBtn');
    btn.disabled = true;
    document.getElementById('socialSubmitText').classList.add('d-none');
    document.getElementById('socialSubmitSpinner').classList.remove('d-none');
  });
</script>
@endpush
