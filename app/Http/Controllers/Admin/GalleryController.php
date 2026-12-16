<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GalleryRequest;
use App\Models\Gallery;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $query = Gallery::query()->orderBy('sort_order')->orderBy('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('title', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('category', $like)
                    ->orWhereLike('description', $like);
            });
        }

        return view('admin.galleries.index', [
            'galleries' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $gallery = new Gallery(['is_active' => true, 'sort_order' => 0]);

        return view('admin.galleries.form', compact('gallery'));
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = Media::store($request->file('image'), 'galleries');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        Gallery::query()->create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(GalleryRequest $request, Gallery $gallery): RedirectResponse
    {
        $data = $request->validated();
        unset($data['image']);

        if ($request->hasFile('image')) {
            Media::delete($gallery->image);
            $data['image'] = Media::store($request->file('image'), 'galleries');
        }

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        Media::delete($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Galeri berhasil dihapus.');
    }
}
