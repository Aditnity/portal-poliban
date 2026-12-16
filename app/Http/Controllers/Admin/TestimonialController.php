<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $query = Testimonial::query()->orderBy('sort_order')->orderBy('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('name', $like)
                    ->orWhereLike('role', $like)
                    ->orWhereLike('quote', $like);
            });
        }

        return view('admin.testimonials.index', [
            'testimonials' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $testimonial = new Testimonial(['is_active' => true, 'sort_order' => 0]);

        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'photo', 'testimonials', null, 'remove_photo');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        Testimonial::query()->create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'photo', 'testimonials', $testimonial->photo, 'remove_photo');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Media::delete($testimonial->photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}
