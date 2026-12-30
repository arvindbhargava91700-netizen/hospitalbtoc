<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class BlogCommentController extends Controller
{
    public function store(Request $request, string $token)
    {
        try {
            $blogId = Crypt::decryptString($token);
            $blog = Blog::findOrFail($blogId);
        } catch (\Throwable $e) {
            abort(404);
        }

        $data = $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:blog_comments,id'],
            'media' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,gif,mp4,webm,ogg', 'max:10240'],
        ]);

        $mediaPath = null;
        $mediaType = null;

        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'comment_' . time() . '_' . uniqid() . '.' . $ext;
            $file->move(public_path('uploads/comments'), $filename);
            $mediaPath = 'uploads/comments/' . $filename;

            if ($ext === 'gif') {
                $mediaType = 'gif';
            } elseif (in_array($ext, ['mp4', 'webm', 'ogg'])) {
                $mediaType = 'video';
            } else {
                $mediaType = 'image';
            }
        }

        BlogComment::create([
            'blog_id' => $blog->id,
            'user_id' => Auth::id(),
            'parent_id' => $data['parent_id'] ?? null,
            'comment' => $data['comment'],
            'media_path' => $mediaPath,
            'media_type' => $mediaType,
        ]);

        return redirect(route('blog.detail', $token) . '#comments')->with('success', 'Comment posted successfully.');
    }
}
