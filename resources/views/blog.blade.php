@extends('layouts.app')

@section('title', 'Blog - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <!-- Blog Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Blog Post</h5>
                <h1 class="display-4">Our Latest Medical Blog Posts</h1>
            </div>
            <div class="row g-5">
                @forelse ($blogs as $blog)
                    <div class="col-xl-4 col-lg-6">
                        <div class="bg-light rounded overflow-hidden h-100 d-flex flex-column">
                            <img class="img-fluid w-100" src="{{ asset($blog->image ?: 'img/blog-1.jpg') }}" alt="{{ $blog->title }}" style="height: 230px; object-fit: cover;">
                            <div class="p-4 flex-grow-1">
                                <a class="h3 d-block mb-3 text-decoration-none text-dark" href="{{ route('blog.detail', \Illuminate\Support\Facades\Crypt::encryptString($blog->id)) }}">
                                    {{ $blog->title }}
                                </a>
                                <p class="m-0">{{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 110) }}</p>
                            </div>
                            <div class="d-flex justify-content-between border-top p-4">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle me-2" src="{{ asset('img/user.jpg') }}" width="25" height="25" alt="{{ $blog->author ?? 'Admin' }}">
                                    <small>{{ $blog->author ?: ($webSetting?->site_name ?? 'Max Cure Hospital') }}</small>
                                </div>
                                <div class="d-flex align-items-center">
                                    <small class="ms-3"><i class="far fa-eye text-primary me-1"></i>{{ $blog->views ?? 0 }}</small>
                                    <a href="{{ route('blog.detail', \Illuminate\Support\Facades\Crypt::encryptString($blog->id)) }}#comments" class="text-decoration-none text-muted">
                                        <small class="ms-3"><i class="far fa-comment text-primary me-1"></i>{{ $blog->comments_count ?? 0 }}</small>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-5">
                        No blog posts published yet.
                    </div>
                @endforelse

                @if ($blogs->hasPages())
                    <div class="col-12 d-flex justify-content-center mt-4">
                        {{ $blogs->links('pagination::bootstrap-4') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- Blog End -->
@endsection
