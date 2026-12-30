<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    @php
        $metaTitle = $webSetting?->meta_title ?: (($webSetting?->site_name ?? 'Max Cure Hospital') . ' - Healthcare & Medical Centre');
        $metaDesc = $webSetting?->meta_description ?: 'Max Cure Hospital - NABH Certified Healthcare Centre in Kanpur';
        $metaKeywords = $webSetting?->meta_keywords ?: 'Max Cure Hospital, Kanpur, Healthcare, Medical Centre';
        $ogImage = asset($webSetting?->og_image ?: ($webSetting?->logo ?: 'images/logo.webp'));
    @endphp
    <title>@yield('title', $metaTitle)</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="{{ $metaKeywords }}" name="keywords">
    <meta content="{{ $metaDesc }}" name="description">

    <!-- Open Graph / WhatsApp / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $metaTitle)">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:image" content="{{ $ogImage }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $metaTitle)">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Favicon & Apple Touch Icon -->
    @php
        $faviconUrl = asset($webSetting?->favicon ?: 'images/favicon.ico');
        $touchIconUrl = asset($webSetting?->logo ?: ($webSetting?->favicon ?: 'images/logo.webp'));
    @endphp
    <link href="{{ $faviconUrl }}" rel="icon">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $touchIconUrl }}">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    @php
        $primaryColor = $webSetting?->primary_color ?: '#13c5dd';
        $secondaryColor = $webSetting?->secondary_color ?: '#1d2a4d';
    @endphp
    <style>
        :root {
            --bs-primary: {{ $primaryColor }};
            --primary: {{ $primaryColor }};
            --secondary: {{ $secondaryColor }};
        }
        .text-primary { color: {{ $primaryColor }} !important; }
        .bg-primary { background-color: {{ $primaryColor }} !important; }
        .btn-primary, .svc-btn, .svc-card:hover .svc-btn {
            background-color: {{ $primaryColor }} !important;
            border-color: {{ $primaryColor }} !important;
            color: #fff !important;
        }
        .btn-outline-primary {
            color: {{ $primaryColor }} !important;
            border-color: {{ $primaryColor }} !important;
        }
        .btn-outline-primary:hover,
        .btn-outline-primary:focus,
        .btn-outline-primary:active {
            background-color: {{ $primaryColor }} !important;
            border-color: {{ $primaryColor }} !important;
            color: #fff !important;
        }
        .border-primary { border-color: {{ $primaryColor }} !important; }
        .svc-badge { color: {{ $primaryColor }} !important; }
        .navbar-light .navbar-nav .nav-link:hover,
        .navbar-light .navbar-nav .nav-link.active {
            color: {{ $primaryColor }} !important;
        }
        .bg-dark { background-color: {{ $secondaryColor }} !important; }
        /* Dynamic Floating Social Bar */
        .floating-social-bar {
            position: fixed;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1030;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 10px 8px;
            background: #f5f7fb;
            border-radius: 999px;
            box-shadow: 0 10px 30px rgba(29, 42, 77, 0.14);
        }
        .floating-social-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #ffffff;
            color: {{ $primaryColor }};
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(29, 42, 77, 0.08);
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }
        .floating-social-btn:hover {
            background: {{ $primaryColor }};
            color: #ffffff;
            transform: scale(1.08);
        }
        @media (max-width: 575.98px) {
            .floating-social-bar {
                right: 10px;
                padding: 8px 6px;
                gap: 8px;
            }
            .floating-social-btn {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('partials.header')

    @yield('content')

    @include('partials.footer')

    @php
        $floatingSocials = array_filter([
            ['url' => $webSetting?->whatsapp_url, 'icon' => 'fab fa-whatsapp', 'label' => 'WhatsApp'],
            ['url' => $webSetting?->facebook_url, 'icon' => 'fab fa-facebook-f', 'label' => 'Facebook'],
            ['url' => $webSetting?->youtube_url, 'icon' => 'fab fa-youtube', 'label' => 'YouTube'],
            ['url' => $webSetting?->instagram_url, 'icon' => 'fab fa-instagram', 'label' => 'Instagram'],
            ['url' => $webSetting?->twitter_url, 'icon' => 'fab fa-twitter', 'label' => 'Twitter'],
            ['url' => $webSetting?->linkedin_url, 'icon' => 'fab fa-linkedin-in', 'label' => 'LinkedIn'],
        ], fn ($item) => ! empty($item['url']));
    @endphp
    @if (count($floatingSocials) > 0)
        <div class="floating-social-bar" aria-label="Social media links">
            @foreach ($floatingSocials as $social)
                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="floating-social-btn" title="{{ $social['label'] }}" aria-label="{{ $social['label'] }}">
                    <i class="{{ $social['icon'] }}"></i>
                </a>
            @endforeach
        </div>
    @endif

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top" aria-label="Back to top"><i class="bi bi-arrow-up"></i><span class="visually-hidden">Back to top</span></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-qr-url]').forEach(function (el) {
                var url = el.getAttribute('data-qr-url');
                var size = parseInt(el.getAttribute('data-qr-size') || '112', 10);
                if (!url || typeof QRCode === 'undefined') return;
                el.innerHTML = '';
                new QRCode(el, {
                    text: url,
                    width: size,
                    height: size,
                    colorDark: '#000000',
                    colorLight: '#ffffff',
                    correctLevel: QRCode.CorrectLevel.L
                });
                el.querySelectorAll('canvas, img').forEach(function (node) {
                    node.style.imageRendering = 'pixelated';
                    node.style.display = 'block';
                });
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
