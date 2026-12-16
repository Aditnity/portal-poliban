<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $query = HeroSlide::query()->orderBy('sort_order')->orderBy('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('title', $like)
                    ->orWhereLike('eyebrow', $like)
                    ->orWhereLike('description', $like);
            });
        }

        return view('admin.hero-slides.index', [
            'slides' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $slide = new HeroSlide(['is_active' => true, 'sort_order' => 0]);

        return view('admin.hero-slides.form', compact('slide'));
    }

    public function store(HeroSlideRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'hero-slides', null, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        return view('admin.hero-slides.form', ['slide' => $heroSlide]);
    }

    public function update(HeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'hero-slides', $heroSlide->image, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Media::delete($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')->with('success', 'Hero slider berhasil dihapus.');
    }
}
