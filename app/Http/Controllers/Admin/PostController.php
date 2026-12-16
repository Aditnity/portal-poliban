<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $type = in_array($request->query('type'), [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)
            ? $request->query('type')
            : null;
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $query = Post::query()->with('author')->latest('published_at')->latest('id');

        if ($type !== null) {
            $query->where('type', $type);
        }

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('title', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('excerpt', $like)
                    ->orWhereLike('category', $like)
                    ->orWhereLike('content', $like);
            });
        }

        return view('admin.posts.index', [
            'posts' => $query->paginate(10)->withQueryString(),
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        $type = in_array($request->query('type'), [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)
            ? $request->query('type')
            : Post::TYPE_BERITA;

        $post = new Post([
            'type' => $type,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        return view('admin.posts.form', compact('post'));
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image'], $data['remove_image']);

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'posts');
        }

        $data['user_id'] = $request->user()->id;

        $post = Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', compact('post'));
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'posts', $post->image, 'remove_image');

        $post->update($data);

        return redirect()
            ->route('admin.posts.index', ['type' => $post->type])
            ->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $type = $post->type;
        Media::delete($post->image);
        $post->delete();

        return redirect()
            ->route('admin.posts.index', ['type' => $type])
            ->with('success', 'Konten berhasil dihapus.');
    }
}
