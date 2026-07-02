<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::orderByDesc('created_at')->paginate(15);
        return view('admin.blog.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.blog.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:300',
            'content' => 'required|string',
            'cover_image' => 'nullable|image|max:5120',
        ]);

        $data = $request->except(['cover_image', '_token']);
        $data['slug'] = Str::slug($request->title) . '-' . Str::random(5);
        $data['published_at'] = $request->is_published ? now() : null;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('blog', 'public');
        }

        BlogPost::create($data);
        return redirect()->route('admin.blog.index')->with('success', 'Bài viết đã được thêm!');
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $request->validate(['title' => 'required|string|max:300', 'content' => 'required']);
        $data = $request->except(['cover_image', '_token', '_method']);
        $data['published_at'] = $request->is_published && !$blog->published_at ? now() : $blog->published_at;

        if ($request->hasFile('cover_image')) {
            if ($blog->cover_image) Storage::disk('public')->delete($blog->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('blog', 'public');
        }

        $blog->update($data);
        return redirect()->route('admin.blog.index')->with('success', 'Bài viết đã được cập nhật!');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        if ($blog->cover_image) Storage::disk('public')->delete($blog->cover_image);
        $blog->delete();
        return redirect()->route('admin.blog.index')->with('success', 'Đã xóa bài viết!');
    }
}
