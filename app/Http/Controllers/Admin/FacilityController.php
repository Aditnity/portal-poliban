<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesMedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    use HandlesMedia;

    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $query = Facility::query()->orderBy('sort_order')->orderBy('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('name', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('description', $like);
            });
        }

        return view('admin.facilities.index', [
            'facilities' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $facility = new Facility(['is_active' => true, 'sort_order' => 0]);

        return view('admin.facilities.form', compact('facility'));
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'facilities', null, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->validated();
        $this->applyImageUpload($request, $data, 'image', 'facilities', $facility->image, 'remove_image');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Media::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
