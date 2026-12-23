<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function newsIndex(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();
        $category = $request->string('kategori')->trim()->toString();

        $posts = Post::news()
            ->published()
            ->with('author')
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('title', "%{$q}%")
                        ->orWhereLike('excerpt', "%{$q}%")
                        ->orWhereLike('content', "%{$q}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        $categories = Post::news()
            ->published()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('public.posts.news-index', compact('posts', 'q', 'category', 'categories'));
    }

    public function newsShow(string $slug): View
    {
        $post = Post::news()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::news()
            ->published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'backRoute' => route('news.index'),
            'backLabel' => 'Berita Kampus',
        ]);
    }

    public function announcementIndex(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $posts = Post::announcements()
            ->published()
            ->with('author')
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('title', "%{$q}%")
                        ->orWhereLike('excerpt', "%{$q}%")
                        ->orWhereLike('content', "%{$q}%");
                });
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        return view('public.posts.announcement-index', compact('posts', 'q'));
    }

    public function announcementShow(string $slug): View
    {
        $post = Post::announcements()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = Post::announcements()
            ->published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.posts.show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'backRoute' => route('announcements.index'),
            'backLabel' => 'Pengumuman Resmi',
        ]);
    }
}
