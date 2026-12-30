@extends('backoffice.layouts.app')

@section('title', 'Notification Setting - ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ' Backoffice')
@section('breadcrumb', 'Settings / Notification Setting')

@section('content')
  @php
    $navTabs = [
        'email' => [
            'label' => 'Email Setting',
            'subtitle' => 'SMTP Mail Server',
            'icon' => 'ri-mail-settings-line',
            'enabled' => (bool) $setting->email_enabled,
        ],
        'whatsapp' => [
            'label' => 'WhatsApp Setting',
            'subtitle' => 'WhatsApp API Alerts',
            'icon' => 'ri-whatsapp-line',
            'enabled' => (bool) $setting->whatsapp_enabled,
        ],
    ];
  @endphp

  <div class="row g-3">
    {{-- Left Vertical Sub-Menu --}}
    <div class="col-lg-4 col-xl-3">
      <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3 px-3">
          <h6 class="mb-0 fw-bold text-dark">
            <i class="ri-notification-3-line text-primary me-1"></i> Notification Channels
          </h6>
          <small class="text-muted">Manage outgoing delivery settings</small>
        </div>
        <div class="card-body p-2">
          <div class="d-flex flex-column gap-2">
            @foreach ($navTabs as $key => $meta)
              <a href="{{ route('backoffice.settings.email', ['tab' => $key]) }}"
                 class="text-decoration-none rounded-3 p-3 d-flex align-items-center justify-content-between gap-2 transition {{ $tab === $key ? 'bg-primary text-white shadow-sm' : 'bg-light text-dark' }}">
                <div class="d-flex align-items-center gap-2 min-w-0">
                  <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $tab === $key ? 'bg-white text-primary' : 'bg-white text-secondary border' }}" style="width: 36px; height: 36px; font-size: 1.05rem;">
                    <i class="{{ $meta['icon'] }}"></i>
                  </span>
                  <div class="min-w-0">
                    <div class="fw-semibold small text-truncate">{{ $meta['label'] }}</div>
                    <div class="text-truncate {{ $tab === $key ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.72rem;">{{ $meta['subtitle'] }}</div>
                  </div>
                </div>
                <span class="badge rounded-pill {{ $meta['enabled'] ? ($tab === $key ? 'bg-white text-success' : 'bg-success') : ($tab === $key ? 'bg-white text-secondary' : 'bg-secondary') }}" style="font-size: 0.65rem;">
                  {{ $meta['enabled'] ? 'ON' : 'OFF' }}
                </span>
              </a>
            @endforeach
          </div>
        </div>
        <div class="card-footer bg-light border-top py-2 px-3">
          <div class="d-flex align-items-center gap-2 small text-muted">
            <i class="ri-shield-check-line text-success"></i>
            <span>Save changes before sending a test.</span>
          </div>
        </div>
      </div>
    </div>

    {{-- Right Content Area --}}
    <div class="col-lg-8 col-xl-9">
      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if ($tab === 'email')
        <div class="row g-3">
          {{-- SMTP Configuration Card --}}
          <div class="col-12 col-xxl-8">
            <div class="card">
              <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h5 class="card-title mb-1">Email / SMTP Configuration</h5>
                  <p class="text-muted small mb-0">Configure your outgoing mail server dynamically. These settings apply to all system emails.</p>
                </div>
                <span class="badge {{ $setting->email_enabled ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3 py-1">
                  {{ $setting->email_enabled ? 'Enabled' : 'Disabled' }}
                </span>
              </div>
              <div class="card-body">
                <form method="POST" action="{{ route('backoffice.settings.email.update') }}" class="notif-form">
                  @csrf
                  @method('PUT')

                  <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="email_enabled" name="email_enabled" value="1" {{ old('email_enabled', $setting->email_enabled) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="email_enabled">Enable Email Notifications</label>
                  </div>

                  <div class="row g-3">
                    <div class="col-md-4">
                      <label class="form-label fw-semibold small">Mail Mailer <span class="text-danger">*</span></label>
                      <select name="mail_mailer" class="form-select form-select-sm" required>
                        @foreach (['smtp' => 'SMTP', 'sendmail' => 'Sendmail', 'log' => 'Log'] as $val => $label)
                          <option value="{{ $val }}" {{ old('mail_mailer', $setting->mail_mailer) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                      </select>
                    </div>

                    <div class="col-md-5">
                      <label class="form-label fw-semibold small">Mail Host <span class="text-danger">*</span></label>
                      <input type="text" name="mail_host" value="{{ old('mail_host', $setting->mail_host) }}" class="form-control form-control-sm" placeholder="smtp.gmail.com" required>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label fw-semibold small">Mail Port <span class="text-danger">*</span></label>
                      <input type="number" name="mail_port" value="{{ old('mail_port', $setting->mail_port) }}" class="form-control form-control-sm" placeholder="587" required>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold small">Mail Username <span class="text-danger">*</span></label>
                      <input type="text" name="mail_username" value="{{ old('mail_username', $setting->mail_username) }}" class="form-control form-control-sm" placeholder="example@gmail.com" required>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold small">Mail Password / App Password</label>
                      <div class="input-group input-group-sm">
                        <input type="password" id="mail_password" name="mail_password" value="{{ old('mail_password', $setting->mail_password) }}" class="form-control" placeholder="Leave blank to keep current">
                        <button type="button" class="btn btn-outline-secondary toggle-secret-btn" data-target="mail_password" title="Show/Hide Password">
                          <i class="ri-eye-line"></i>
                        </button>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <label class="form-label fw-semibold small">Encryption</label>
                      <select name="mail_encryption" class="form-select form-select-sm">
                        <option value="">None</option>
                        <option value="tls" {{ old('mail_encryption', $setting->mail_encryption) === 'tls' ? 'selected' : '' }}>TLS</option>
                        <option value="ssl" {{ old('mail_encryption', $setting->mail_encryption) === 'ssl' ? 'selected' : '' }}>SSL</option>
                      </select>
                    </div>

                    <div class="col-md-4">
                      <label class="form-label fw-semibold small">From Address <span class="text-danger">*</span></label>
                      <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $setting->mail_from_address) }}" class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-4">
                      <label class="form-label fw-semibold small">From Name <span class="text-danger">*</span></label>
                      <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $setting->mail_from_name) }}" class="form-control form-control-sm" required>
                    </div>
                  </div>

                  <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                      <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                      <i class="ri-save-line me-1 btn-icon"></i>
                      <span>Save Email Settings</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          {{-- Send Test Email Card --}}
          <div class="col-12 col-xxl-4">
            <div class="card">
              <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-1"><i class="ri-mail-send-line text-primary me-1"></i> Test Email</h5>
                <p class="text-muted small mb-0">Send a quick test message to verify your SMTP configuration.</p>
              </div>
              <div class="card-body">
                <form method="POST" action="{{ route('backoffice.settings.email.test') }}" class="notif-form">
                  @csrf
                  <div class="mb-3">
                    <label for="test_email" class="form-label fw-semibold small">Recipient Email <span class="text-danger">*</span></label>
                    <input type="email"
                           id="test_email"
                           name="test_email"
                           value="{{ old('test_email', $setting->mail_username) }}"
                           class="form-control form-control-sm"
                           placeholder="Enter email to test"
                           required>
                  </div>
                  <button type="submit" class="btn btn-success btn-sm w-100">
                    <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                    <i class="ri-send-plane-line me-1 btn-icon"></i>
                    <span>Send Test Email</span>
                  </button>
                </form>

                <div class="mt-3 p-3 bg-light rounded small text-muted">
                  <div class="fw-semibold text-dark mb-1">Active Config Summary</div>
                  <div><strong>Status:</strong> {{ $setting->email_enabled ? 'Enabled' : 'Disabled' }}</div>
                  <div><strong>Host:</strong> {{ $setting->mail_host }}:{{ $setting->mail_port }}</div>
                  <div><strong>Encryption:</strong> {{ strtoupper($setting->mail_encryption ?: 'NONE') }}</div>
                  <div><strong>From:</strong> {{ $setting->mail_from_address }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @else
        {{-- WhatsApp Setting Tab --}}
        <div class="row g-3">
          <div class="col-12 col-xxl-8">
            <div class="card">
              <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div>
                  <h5 class="card-title mb-1"><i class="ri-whatsapp-line text-success me-1"></i> WhatsApp API Configuration</h5>
                  <p class="text-muted small mb-0">Configure your WhatsApp Business API credentials for appointment alerts, receipts, and notifications.</p>
                </div>
                <span class="badge {{ $setting->whatsapp_enabled ? 'bg-success' : 'bg-secondary' }} rounded-pill px-3 py-1">
                  {{ $setting->whatsapp_enabled ? 'Enabled' : 'Disabled' }}
                </span>
              </div>
              <div class="card-body">
                <form method="POST" action="{{ route('backoffice.settings.whatsapp.update') }}" class="notif-form">
                  @csrf
                  @method('PUT')

                  <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="whatsapp_enabled" name="whatsapp_enabled" value="1" {{ old('whatsapp_enabled', $setting->whatsapp_enabled) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="whatsapp_enabled">Enable WhatsApp Notifications</label>
                  </div>

                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label fw-semibold small">API Base URL</label>
                      <input type="url" name="whatsapp_api_url" value="{{ old('whatsapp_api_url', $setting->whatsapp_api_url) }}" class="form-control form-control-sm" placeholder="https://whatsbot.tech/api/send_sms">
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold small">Device ID / Instance ID (Optional)</label>
                      <input type="text" name="whatsapp_instance_id" value="{{ old('whatsapp_instance_id', $setting->whatsapp_instance_id) }}" class="form-control form-control-sm" placeholder="e.g. 5 (optional for WhatsBot)">
                    </div>

                    <div class="col-md-6">
                      <label class="form-label fw-semibold small">API Token / Access Key</label>
                      <div class="input-group input-group-sm">
                        <input type="password" id="whatsapp_api_token" name="whatsapp_api_token" value="{{ old('whatsapp_api_token', $setting->whatsapp_api_token) }}" class="form-control" placeholder="Leave blank to keep current token">
                        <button type="button" class="btn btn-outline-secondary toggle-secret-btn" data-target="whatsapp_api_token" title="Show/Hide Token">
                          <i class="ri-eye-line"></i>
                        </button>
                      </div>
                    </div>

                    <div class="col-md-4">
                      <label class="form-label fw-semibold small">Sender WhatsApp Number</label>
                      <input type="text" name="whatsapp_sender_number" value="{{ old('whatsapp_sender_number', $setting->whatsapp_sender_number) }}" class="form-control form-control-sm" placeholder="e.g. 9305196507">
                    </div>

                    <div class="col-md-2">
                      <label class="form-label fw-semibold small">Country Code</label>
                      <input type="text" name="whatsapp_country_code" value="{{ old('whatsapp_country_code', $setting->whatsapp_country_code ?: '+91') }}" class="form-control form-control-sm" placeholder="+91">
                    </div>
                  </div>

                  <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                      <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                      <i class="ri-save-line me-1 btn-icon"></i>
                      <span>Save WhatsApp Settings</span>
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>

          {{-- Test WhatsApp Card --}}
          <div class="col-12 col-xxl-4">
            <div class="card">
              <div class="card-header bg-white border-bottom py-3">
                <h5 class="card-title mb-1"><i class="ri-whatsapp-line text-success me-1"></i> Test WhatsApp</h5>
                <p class="text-muted small mb-0">Send a test message to verify your WhatsApp API connection.</p>
              </div>
              <div class="card-body">
                <form method="POST" action="{{ route('backoffice.settings.whatsapp.test') }}" class="notif-form">
                  @csrf
                  <div class="mb-3">
                    <label for="test_phone" class="form-label fw-semibold small">Recipient Phone <span class="text-danger">*</span></label>
                    <input type="text"
                           id="test_phone"
                           name="test_phone"
                           value="{{ old('test_phone', $setting->whatsapp_sender_number ?: ($webSetting?->phone ?? '')) }}"
                           class="form-control form-control-sm"
                           placeholder="e.g. 9305196507"
                           required>
                  </div>
                  <div class="mb-3">
                    <label for="test_message" class="form-label fw-semibold small">Test Message (Optional)</label>
                    <textarea id="test_message" name="test_message" rows="2" class="form-control form-control-sm" placeholder="Leave blank for default test message">{{ old('test_message') }}</textarea>
                  </div>
                  <button type="submit" class="btn btn-success btn-sm w-100">
                    <span class="spinner-border spinner-border-sm me-1 d-none" role="status" aria-hidden="true"></span>
                    <i class="ri-send-plane-line me-1 btn-icon"></i>
                    <span>Send Test WhatsApp</span>
                  </button>
                </form>

                <div class="mt-3 p-3 bg-light rounded small text-muted">
                  <div class="fw-semibold text-dark mb-1">Active Config Summary</div>
                  <div><strong>Status:</strong> {{ $setting->whatsapp_enabled ? 'Enabled' : 'Disabled' }}</div>
                  <div><strong>API URL:</strong> {{ $setting->whatsapp_api_url ?: 'Not set' }}</div>
                  <div><strong>Instance / ID:</strong> {{ $setting->whatsapp_instance_id ?: 'Not set' }}</div>
                  <div><strong>Sender:</strong> {{ $setting->whatsapp_country_code ?: '+91' }} {{ $setting->whatsapp_sender_number ?: 'Not set' }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-secret-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        const input = document.getElementById(btn.getAttribute('data-target'));
        const icon = btn.querySelector('i');
        if (!input) return;
        if (input.type === 'password') {
          input.type = 'text';
          if (icon) icon.className = 'ri-eye-off-line';
        } else {
          input.type = 'password';
          if (icon) icon.className = 'ri-eye-line';
        }
      });
    });

    document.querySelectorAll('.notif-form').forEach(function (form) {
      form.addEventListener('submit', function () {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
          btn.disabled = true;
          btn.querySelector('.spinner-border')?.classList.remove('d-none');
          btn.querySelector('.btn-icon')?.classList.add('d-none');
        }
      });
    });
  });
</script>
@endpush
