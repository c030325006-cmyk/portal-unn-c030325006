<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->string('type')->trim()->toString();
        $q = $request->string('q')->trim()->toString();

        $posts = Post::with('author')
            ->when(in_array($type, Post::TYPES, true), fn ($query) => $query->where('type', $type))
            ->when($q !== '', function ($query) use ($q): void {
                $query->where(function ($sub) use ($q): void {
                    $sub->whereLike('title', "%{$q}%")
                        ->orWhereLike('category', "%{$q}%")
                        ->orWhereLike('excerpt', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', compact('posts', 'type', 'q'));
    }

    public function create(Request $request): View
    {
        $defaultType = in_array($request->query('type'), Post::TYPES, true)
            ? $request->query('type')
            : Post::TYPE_NEWS;

        $post = new Post([
            'type' => $defaultType,
            'is_published' => true,
            'is_featured' => false,
        ]);

        return view('admin.posts.form', compact('post'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $this->prepareAttributes($request);
        $data['user_id'] = $request->user()?->id;

        Post::create($data);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten berita/pengumuman berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(StorePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($this->prepareAttributes($request, $post));

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten berita/pengumuman berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteStoredFile($post->image_path);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Konten berita/pengumuman berhasil dihapus.');
    }

    private function prepareAttributes(StorePostRequest $request, ?Post $existing = null): array
    {
        $data = $request->safe()->only([
            'type',
            'title',
            'category',
            'excerpt',
            'content',
            'expires_at',
        ]);

        $data['slug'] = Post::generateUniqueSlug(
            $data['title'],
            $request->input('slug'),
            $existing?->id
        );
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published']
            ? ($existing?->published_at ?? now())
            : null;

        if ($request->hasFile('image')) {
            if ($existing) {
                $this->deleteStoredFile($existing->image_path);
            }
            $data['image_path'] = $request->file('image')->store('posts', config('filesystems.default'));
        }

        return $data;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (filled($path) && ! str_starts_with($path, '/') && ! str_starts_with($path, 'http')) {
            Storage::disk(config('filesystems.default'))->delete($path);
        }
    }
}
