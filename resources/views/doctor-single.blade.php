@extends('layouts.app')

@section('title', ($doctor?->name ?? 'Doctor Details') . ' - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    @php
        $rawBio = $doctor?->bio ?: ($doctor?->name . ' is a specialist in ' . $doctor?->department . ' at ' . ($webSetting?->site_name ?? 'Max Cure Hospital') . ', Kanpur, committed to providing safe, ethical, and compassionate patient care.');
        $safeBio = strip_tags($rawBio, '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><h5><h6>');
        $availability = is_array($doctor?->availability)
            ? $doctor->availability
            : (is_string($doctor?->availability) ? json_decode($doctor->availability, true) : []);

        $today = now('Asia/Kolkata')->format('l');
        $slots = [];
        foreach (is_array($availability) ? $availability : [] as $day => $time) {
            $text = is_array($time)
                ? trim(($time['from'] ?? '') . ' - ' . ($time['to'] ?? ''), ' -')
                : (is_string($time) ? trim($time) : '');
            if ($text !== '') {
                $slots[] = ['day' => is_string($day) ? ucfirst($day) : '', 'time' => $text];
            }
        }
        $onToday = collect($slots)->contains(fn ($s) => strcasecmp($s['day'], $today) === 0);
    @endphp

    <style>
        .dx{--c:#e12454;--navy:#1d2a4d;--soft:#fdeef2}
        .dx .doc-card{position:relative;overflow:hidden;background:#fff;border-radius:1.8rem;box-shadow:0 25px 60px rgba(29,42,77,.12);animation:dx-up .7s both}
        .dx .doc-card::before{content:"";position:absolute;inset:0 0 auto;height:7px;background:linear-gradient(90deg,var(--c),#ff8fab,var(--navy),var(--c));background-size:300% 100%;animation:dx-flow 6s linear infinite}
        .dx .doc-photo-wrap{position:relative;overflow:hidden;min-height:420px;border-radius:1.4rem;box-shadow:0 18px 40px rgba(225,36,84,.2)}
        .dx .doc-photo-wrap img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:top;transition:transform .8s}
        .dx .doc-photo-wrap:hover img{transform:scale(1.06)}
        .dx .pharmacy-stock-badge{animation:dx-pulse 2s infinite}
        .dx .doc-name{color:var(--navy);font-size:clamp(2rem,4vw,3rem);font-weight:800}
        .dx .doc-qual{color:var(--c);font-weight:700}
        .dx .dx-today{border-radius:50rem;padding:.3rem .9rem;font-size:.78rem;font-weight:700;background:#e7f8ee;color:#12733f}
        .dx .doc-bio{padding:1rem 1.3rem;border-left:4px solid var(--c);border-radius:0 1rem 1rem 0;background:var(--soft)}
        .dx .doc-bio p:last-child{margin-bottom:0}
        .dx .doc-info-item{height:100%;transition:transform .25s,box-shadow .25s,border-color .25s}
        .dx .doc-info-item:hover{transform:translateY(-4px);border-color:var(--c);box-shadow:0 12px 25px rgba(225,36,84,.14)}
        .dx .doc-info-item:hover .doc-info-icon{background:var(--c);color:#fff;transform:rotate(360deg)}
        .dx .doc-info-icon{transition:transform .5s,background .3s}
        .dx .doc-info-value{overflow-wrap:anywhere}
        .dx .dx-week{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.6rem}
        .dx .dx-day{padding:.7rem .9rem;border:1px solid #f4c9d4;border-radius:.9rem;background:#fff;animation:dx-up .5s both;transition:transform .2s}
        .dx .dx-day:hover{transform:translateY(-3px)}
        .dx .dx-day strong{display:block;color:var(--c);font-size:.85rem}
        .dx .dx-day span{color:var(--navy);font-size:.78rem;font-weight:600}
        .dx .dx-day.now{background:var(--c);border-color:var(--c);box-shadow:0 10px 22px rgba(225,36,84,.3)}
        .dx .dx-day.now strong,.dx .dx-day.now span{color:#fff}
        .dx .pdp-action-btn{transition:transform .2s,box-shadow .2s}
        .dx .pdp-action-btn:hover{transform:translateY(-3px);box-shadow:0 12px 24px rgba(225,36,84,.3)}
        @keyframes dx-up{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
        @keyframes dx-flow{to{background-position:300% 0}}
        @keyframes dx-pulse{0%{box-shadow:0 0 0 0 rgba(25,135,84,.6)}100%{box-shadow:0 0 0 12px rgba(25,135,84,0)}}
        @media (prefers-reduced-motion:reduce){.dx *,.dx *::before{animation:none!important;transition:none!important}}
    </style>

    <div class="pharmacy-page-wrap dx py-5">
        <div class="container">
            <div class="doc-card p-3 p-md-4 p-lg-5">
                <div class="row g-4 g-lg-5 align-items-stretch">
                    <!-- Left: Doctor Portrait -->
                    <div class="col-lg-4 d-flex">
                        <div class="doc-photo-wrap w-100">
                            <img src="{{ asset($doctor?->photo ?: 'img/team-1.jpg') }}" alt="{{ $doctor?->name ?? 'Doctor' }}">
                            <span class="pharmacy-stock-badge">
                                <i class="fa fa-check-circle me-1"></i>Verified Specialist
                            </span>
                        </div>
                    </div>

                    <!-- Right: Doctor Details -->
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="pharmacy-cat-badge text-uppercase">{{ $doctor?->department ?? 'Specialist' }}</span>
                            @if ($onToday)
                                <span class="dx-today"><i class="fa fa-calendar-check me-1"></i>Scheduled today</span>
                            @endif
                            @if ($doctor?->blood_group)
                                <span class="badge bg-light text-danger border rounded-pill px-3 py-1">
                                    <i class="fa fa-tint me-1"></i>{{ $doctor->blood_group }}
                                </span>
                            @endif
                        </div>

                        <h1 class="doc-name mb-1">{{ $doctor?->name ?? 'Doctor Details' }}</h1>
                        @if ($doctor?->qualification)
                            <p class="doc-qual mb-3">
                                <i class="fa fa-graduation-cap me-1"></i>{{ $doctor->qualification }}
                            </p>
                        @endif

                        <!-- Formatted Bio (HTML rendered cleanly) -->
                        <div class="doc-bio mb-4">
                            {!! $safeBio !!}
                        </div>

                        <!-- Contact & Info Grid -->
                        <div class="row g-3 mb-4">
                            @if ($doctor?->phone)
                                <div class="col-sm-6">
                                    <div class="doc-info-item">
                                        <div class="doc-info-icon"><i class="fa fa-phone-alt"></i></div>
                                        <div>
                                            <div class="doc-info-label">Contact Number</div>
                                            <a href="tel:{{ $doctor->phone }}" class="doc-info-value">{{ $doctor->phone }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($doctor?->email)
                                <div class="col-sm-6">
                                    <div class="doc-info-item">
                                        <div class="doc-info-icon"><i class="fa fa-envelope"></i></div>
                                        <div>
                                            <div class="doc-info-label">Email Address</div>
                                            <a href="mailto:{{ $doctor->email }}" class="doc-info-value">{{ $doctor->email }}</a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-sm-6">
                                <div class="doc-info-item">
                                    <div class="doc-info-icon"><i class="fa fa-hospital"></i></div>
                                    <div>
                                        <div class="doc-info-label">Department</div>
                                        <div class="doc-info-value">{{ $doctor?->department ?? 'General' }}</div>
                                    </div>
                                </div>
                            </div>

                            @if ($doctor?->address)
                                <div class="col-sm-6">
                                    <div class="doc-info-item">
                                        <div class="doc-info-icon"><i class="fa fa-map-marker-alt"></i></div>
                                        <div>
                                            <div class="doc-info-label">Address</div>
                                            <div class="doc-info-value">{{ $doctor->address }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Availability Schedule -->
                        @if (count($slots) > 0)
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark mb-2">
                                    <i class="fa fa-clock text-primary me-1"></i> Weekly Availability
                                </h6>
                                <div class="dx-week">
                                    @foreach ($slots as $slot)
                                        <div class="dx-day {{ strcasecmp($slot['day'], $today) === 0 ? 'now' : '' }}"
                                             style="animation-delay: {{ $loop->index * 70 }}ms">
                                            <strong>{{ $slot['day'] !== '' ? $slot['day'] : 'Timing' }}{{ strcasecmp($slot['day'], $today) === 0 ? ' (Today)' : '' }}</strong>
                                            <span>{{ $slot['time'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Action Buttons -->
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('appointment') }}" class="btn btn-primary pdp-action-btn">
                                <i class="fa fa-calendar-check me-2"></i>Make An Appointment
                            </a>
                            @if ($doctor?->phone)
                                <a href="tel:{{ $doctor->phone }}" class="btn btn-outline-primary pdp-action-btn">
                                    <i class="fa fa-phone-alt me-2"></i>Call Now
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection