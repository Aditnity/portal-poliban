<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request): View
    {
        $search = is_string($request->query('q')) ? trim($request->query('q')) : '';

        $query = Page::query()->latest('id');

        if ($search !== '') {
            $like = '%'.$search.'%';
            $query->where(function ($builder) use ($like) {
                $builder->whereLike('title', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('content', $like);
            });
        }

        return view('admin.pages.index', [
            'pages' => $query->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        $page = new Page(['is_published' => true]);

        return view('admin.pages.form', compact('page'));
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $data = $this->baseData($request);
        $data['meta'] = $this->buildMeta($request, $data['slug']);

        Page::query()->create($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil ditambahkan.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $data = $this->baseData($request);

        if ($page->slug === 'sambutan' && $data['slug'] !== 'sambutan') {
            Media::delete(Arr::get($page->meta ?? [], 'foto'));
        }

        $data['meta'] = $this->buildMeta($request, $data['slug'], $page);

        $page->update($data);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->slug === 'sambutan') {
            Media::delete(Arr::get($page->meta ?? [], 'foto'));
        }

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function baseData(PageRequest $request): array
    {
        $data = $request->validated();

        return [
            'slug' => $data['slug'],
            'title' => $data['title'],
            'content' => $data['content'] ?? null,
            'is_published' => (bool) ($data['is_published'] ?? false),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function buildMeta(PageRequest $request, string $slug, ?Page $page = null): ?array
    {
        $oldMeta = $page?->meta ?? [];

        if ($slug === 'sambutan') {
            $foto = Arr::get($oldMeta, 'foto');

            if ($request->hasFile('foto')) {
                Media::delete($foto);
                $foto = Media::store($request->file('foto'), 'pages');
            } elseif ($request->boolean('remove_foto')) {
                Media::delete($foto);
                $foto = null;
            }

            return [
                'nama' => trim((string) $request->input('nama', '')),
                'jabatan' => trim((string) $request->input('jabatan', '')),
                'kutipan' => trim((string) $request->input('kutipan', '')),
                'foto' => $foto,
            ];
        }

        if ($slug === 'profil') {
            return [
                'misi' => $this->lines($request->input('misi')),
                'nilai' => $this->pairs($request->input('nilai'), 'deskripsi'),
                'sejarah' => $this->paragraphs($request->input('sejarah')),
                'pimpinan' => $this->pairs($request->input('pimpinan'), 'jabatan'),
            ];
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function lines(mixed $value): array
    {
        return collect(preg_split('/\R/', (string) $value) ?: [])
            ->map(fn (string $line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function paragraphs(mixed $value): array
    {
        return collect(preg_split('/\R{2,}/', trim((string) $value)) ?: [])
            ->map(fn (string $paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function pairs(mixed $value, string $secondKey): array
    {
        return collect($this->lines($value))
            ->map(function (string $line) use ($secondKey) {
                $parts = array_map('trim', explode('|', $line, 2));

                if (count($parts) < 2 || $parts[0] === '' || $parts[1] === '') {
                    return null;
                }

                return ['nama' => $parts[0], $secondKey => $parts[1]];
            })
            ->filter()
            ->values()
            ->all();
    }
}
