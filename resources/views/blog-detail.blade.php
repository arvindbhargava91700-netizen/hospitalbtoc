@extends('layouts.app')

@section('title', $blog->title . ' - ' . ($webSetting?->site_name ?? 'Max Cure Hospital'))

@section('content')
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="mb-4">
                        <a href="{{ route('blog') }}" class="text-primary fw-bold text-decoration-none">&larr; Back to Blog</a>
                    </div>
                    @if ($blog->category)
                        <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">{{ $blog->category }}</span>
                    @endif
                    <h1 class="display-5 mb-3">{{ $blog->title }}</h1>
                    <p class="text-muted mb-4">
                        <i class="bi bi-person me-1"></i> {{ $blog->author ?: ($webSetting?->site_name ?? 'Max Cure Hospital') }}
                        &nbsp;&bull;&nbsp;
                        <i class="bi bi-calendar me-1"></i> {{ $blog->created_at?->format('d M Y') }}
                        &nbsp;&bull;&nbsp;
                        <i class="far fa-eye text-primary me-1"></i> {{ $blog->views }}
                        &nbsp;&bull;&nbsp;
                        <i class="far fa-comment text-primary me-1"></i> {{ $blog->comments_count }}
                    </p>
                    <img src="{{ asset($blog->image ?: 'img/blog-1.jpg') }}" alt="{{ $blog->title }}" class="img-fluid rounded w-100 mb-4" style="max-height: 440px; object-fit: cover;">
                    <div class="blog-content mb-5" style="line-height: 1.8; font-size: 1.05rem;">
                        {!! $blog->content !!}
                    </div>

                    <!-- Comments Section -->
                    <div id="comments" class="border-top pt-5">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="mb-0">{{ $blog->comments_count }} Comments</h3>
                            @auth
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-muted">Logged in as <strong>{{ auth()->user()->name }}</strong></span>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">Logout</button>
                                    </form>
                                </div>
                            @endauth
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif

                        @auth
                            <div class="bg-light rounded p-4 mb-5">
                                <h5 class="mb-3">Leave a Comment</h5>
                                <form method="POST" action="{{ route('blog.comments.store', $token) }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <textarea name="comment" rows="3" class="form-control bg-white border-0" placeholder="Write your comment..." required></textarea>
                                    </div>
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                        <div>
                                            <label class="btn btn-sm btn-outline-primary mb-0">
                                                <i class="bi bi-image me-1"></i> Add Image / GIF / Video
                                                <input type="file" name="media" class="d-none" accept="image/*,.gif,video/mp4,video/webm,video/ogg">
                                            </label>
                                        </div>
                                        <button type="submit" class="btn btn-primary px-4">Post Comment</button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <div class="bg-light rounded p-4 mb-5 text-center">
                                <p class="mb-3">Please login to post a comment, reply, or share an image, GIF, or video.</p>
                                <a href="{{ route('login') }}" class="btn btn-primary me-2">Login</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
                            </div>
                        @endauth

                        <!-- Comments List -->
                        @forelse ($blog->comments as $comment)
                            <div class="d-flex mb-4 p-4 bg-light rounded">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 45px; height: 45px; font-weight: 700;">
                                    {{ strtoupper(substr($comment->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-bold">{{ $comment->user->name ?? 'User' }}</h6>
                                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-2">{{ $comment->comment }}</p>

                                    @if ($comment->media_path)
                                        <div class="mb-3">
                                            @if ($comment->media_type === 'video')
                                                <video controls class="rounded" style="max-width: 100%; max-height: 280px;">
                                                    <source src="{{ asset($comment->media_path) }}">
                                                </video>
                                            @else
                                                <img src="{{ asset($comment->media_path) }}" alt="Comment media" class="img-fluid rounded" style="max-height: 260px;">
                                            @endif
                                        </div>
                                    @endif

                                    @auth
                                        <button type="button" class="btn btn-sm btn-link text-primary p-0 fw-bold" data-bs-toggle="collapse" data-bs-target="#replyForm{{ $comment->id }}">
                                            <i class="bi bi-reply me-1"></i>Reply
                                        </button>

                                        <div class="collapse mt-3" id="replyForm{{ $comment->id }}">
                                            <form method="POST" action="{{ route('blog.comments.store', $token) }}" enctype="multipart/form-data" class="bg-white p-3 rounded">
                                                @csrf
                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                <div class="mb-2">
                                                    <textarea name="comment" rows="2" class="form-control bg-light border-0" placeholder="Write a reply..." required></textarea>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <label class="btn btn-sm btn-outline-secondary mb-0">
                                                        <i class="bi bi-paperclip me-1"></i> Media
                                                        <input type="file" name="media" class="d-none" accept="image/*,.gif,video/mp4,video/webm,video/ogg">
                                                    </label>
                                                    <button type="submit" class="btn btn-sm btn-primary">Send Reply</button>
                                                </div>
                                            </form>
                                        </div>
                                    @endauth

                                    <!-- Replies -->
                                    @foreach ($comment->replies as $reply)
                                        <div class="d-flex mt-3 p-3 bg-white rounded">
                                            <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center flex-shrink-0 me-3" style="width: 36px; height: 36px; font-weight: 700; font-size: 0.85rem;">
                                                {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <h6 class="mb-0 fw-bold small">{{ $reply->user->name ?? 'User' }}</h6>
                                                    <small class="text-muted">{{ $reply->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-2 small">{{ $reply->comment }}</p>
                                                @if ($reply->media_path)
                                                    @if ($reply->media_type === 'video')
                                                        <video controls class="rounded" style="max-width: 100%; max-height: 200px;">
                                                            <source src="{{ asset($reply->media_path) }}">
                                                        </video>
                                                    @else
                                                        <img src="{{ asset($reply->media_path) }}" alt="Reply media" class="img-fluid rounded" style="max-height: 180px;">
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-muted">No comments yet. Be the first to comment!</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
