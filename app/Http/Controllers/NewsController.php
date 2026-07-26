<?php

namespace App\Http\Controllers;

use App\Models\NewsPost;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('pages.news.index', [
            'posts' => NewsPost::query()->published()->latestFirst()->paginate(9),
        ]);
    }

    public function show(NewsPost $post): View
    {
        abort_unless($post->is_published && $post->published_at?->isPast(), 404);

        return view('pages.news.show', [
            'post' => $post,
            'morePosts' => NewsPost::query()
                ->published()
                ->latestFirst()
                ->whereKeyNot($post->getKey())
                ->take(3)
                ->get(),
        ]);
    }
}
