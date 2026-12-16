<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    private const NEWS_PER_PAGE = 6;

    private const FALLBACK_IMAGE = 'https://placehold.co/1200x675/1e3a8a/ffffff?text=Poliban';

    public function home(): View
    {
        $slides = HeroSlide::query()
            ->active()
            ->ordered()
            ->get()
            ->map(fn (HeroSlide $slide) => [
                'image' => Media::url($slide->image) ?? self::FALLBACK_IMAGE,
                'eyebrow' => $slide->eyebrow,
                'title' => $slide->title,
                'description' => $slide->description,
                'button_text' => $slide->button_text,
                'button_url' => $slide->button_url,
            ])
            ->all();

        $sambutanPage = Page::query()
            ->where('slug', 'sambutan')
            ->where('is_published', true)
            ->first();

        $sambutan = null;

        if ($sambutanPage) {
            $meta = $sambutanPage->meta ?? [];

            $sambutan = [
                'nama' => $meta['nama'] ?? '',
                'jabatan' => $meta['jabatan'] ?? '',
                'foto' => Media::url($meta['foto'] ?? null)
                    ?? 'https://placehold.co/800x1000/1e3a8a/ffffff?text=Pimpinan',
                'kutipan' => $meta['kutipan'] ?? '',
                'isi' => $this->paragraphs($sambutanPage->content),
            ];
        }

        $berita = Post::query()
            ->with('author')
            ->where('type', Post::TYPE_BERITA)
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $pengumuman = Post::query()
            ->with('author')
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $programs = StudyProgram::query()->active()->ordered()->take(3)->get();
        $facilities = Facility::query()->active()->ordered()->take(3)->get();
        $galeri = Gallery::query()->active()->ordered()->get();
        $testimoni = Testimonial::query()->active()->ordered()->get();

        return view('pages.home', compact(
            'slides',
            'sambutan',
            'berita',
            'pengumuman',
            'programs',
            'facilities',
            'galeri',
            'testimoni'
        ));
    }

    public function profile(): View
    {
        $page = Page::query()
            ->where('slug', 'profil')
            ->where('is_published', true)
            ->first();

        $meta = $page?->meta ?? [];

        $visi = $page?->content ?? '';
        $misi = $this->stringList($meta['misi'] ?? []);
        $sejarah = $this->stringList($meta['sejarah'] ?? []);

        $nilai = collect($meta['nilai'] ?? [])
            ->filter(fn ($item) => is_array($item) && filled($item['nama'] ?? null))
            ->map(fn (array $item) => [
                'nama' => (string) $item['nama'],
                'deskripsi' => (string) ($item['deskripsi'] ?? ''),
            ])
            ->values()
            ->all();

        $pimpinan = collect($meta['pimpinan'] ?? [])
            ->filter(fn ($item) => is_array($item) && filled($item['nama'] ?? null))
            ->map(fn (array $item) => [
                'nama' => (string) $item['nama'],
                'jabatan' => (string) ($item['jabatan'] ?? ''),
            ])
            ->values()
            ->all();

        return view('pages.profile', compact('visi', 'misi', 'nilai', 'sejarah', 'pimpinan'));
    }

    public function studyPrograms(): View
    {
        $programs = StudyProgram::query()->active()->ordered()->get();

        return view('pages.study-programs', compact('programs'));
    }

    public function facilities(): View
    {
        $facilities = Facility::query()->active()->ordered()->get();

        return view('pages.facilities', compact('facilities'));
    }

    public function news(Request $request): View
    {
        $queryParam = $request->query('q');
        $search = is_string($queryParam) ? trim($queryParam) : '';

        $query = Post::query()
            ->with('author')
            ->where('type', Post::TYPE_BERITA)
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $builder) use ($like) {
                $builder->whereLike('title', $like)
                    ->orWhereLike('slug', $like)
                    ->orWhereLike('excerpt', $like)
                    ->orWhereLike('content', $like)
                    ->orWhereLike('category', $like)
                    ->orWhereHas('author', fn (Builder $author) => $author->whereLike('name', $like));
            });
        }

        $posts = $query->paginate(self::NEWS_PER_PAGE)->withQueryString();

        return view('pages.news.index', [
            'posts' => $posts,
            'search' => $search,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $post = Post::query()
            ->with('author')
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        $relatedQuery = Post::query()
            ->with('author')
            ->where('type', $post->type)
            ->published()
            ->whereKeyNot($post->id);

        if (filled($post->category)) {
            $sameCategory = (clone $relatedQuery)
                ->where('category', $post->category)
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        } else {
            $sameCategory = collect();
        }

        if ($sameCategory->count() < 3) {
            $others = (clone $relatedQuery)
                ->whereKeyNot($sameCategory->pluck('id')->all())
                ->orderByDesc('published_at')
                ->take(3 - $sameCategory->count())
                ->get();

            $related = $sameCategory->concat($others)->values();
        } else {
            $related = $sameCategory;
        }

        return view('pages.news.show', compact('post', 'related'));
    }

    /**
     * @return array<int, string>
     */
    private function paragraphs(?string $content): array
    {
        return collect(preg_split('/\R{2,}/', trim((string) $content)) ?: [])
            ->map(fn (string $paragraph) => trim($paragraph))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return collect($value)
            ->filter(fn ($item) => is_string($item) && trim($item) !== '')
            ->map(fn (string $item) => trim($item))
            ->values()
            ->all();
    }
}
