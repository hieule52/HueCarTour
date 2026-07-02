<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Services\SeoService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private readonly SeoService $seoService) {}

    public function index(): View
    {
        $meta = $this->seoService->getMetaForPage('blog');
        $posts = BlogPost::published()->paginate(9);
        return view('frontend.blog.index', compact('meta', 'posts'));
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->is_published, 404);
        $post->incrementViews();
        $meta = $this->seoService->getMetaForPage("blog_{$post->slug}", [
            'title' => $post->getTranslatedTitle() . ' - HueCarTour',
            'description' => $post->getTranslatedExcerpt(),
            'og_image' => $post->getCoverImageUrl(),
        ]);
        $related = BlogPost::published()->where('id', '!=', $post->id)->limit(3)->get();
        return view('frontend.blog.show', compact('post', 'meta', 'related'));
    }
}
