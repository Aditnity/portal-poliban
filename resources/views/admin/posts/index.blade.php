@extends('layouts.admin')

@php
    $title = match ($type) {
        \App\Models\Post::TYPE_BERITA => 'Berita',
        \App\Models\Post::TYPE_PENGUMUMAN => 'Pengumuman',
        default => 'Berita & Pengumuman',
    };
@endphp

@section('title', $title)

@section('content')
    <x-admin.page-header
        :title="$title"
        description="Kelola konten berita dan pengumuman yang tampil di portal publik."
    >
        <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Berita
        </a>
        <a href="{{ route('admin.posts.create', ['type' => 'pengumuman']) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-navy text-navy text-sm font-semibold hover:bg-navy hover:text-white transition-colors">
            Tambah Pengumuman
        </a>
    </x-admin.page-header>

    <div class="flex flex-wrap gap-2 mb-5">
        @php
            $tabs = [
                ['label' => 'Semua', 'type' => null],
                ['label' => 'Berita', 'type' => \App\Models\Post::TYPE_BERITA],
                ['label' => 'Pengumuman', 'type' => \App\Models\Post::TYPE_PENGUMUMAN],
            ];
        @endphp
        @foreach ($tabs as $tab)
            <a href="{{ route('admin.posts.index', array_filter(['type' => $tab['type']])) }}"
               class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium border transition-colors {{ $type === $tab['type'] ? 'bg-navy text-white border-navy' : 'bg-white text-slate-700 border-slate-200 hover:border-gold hover:text-gold' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>

    <x-admin.search-bar
        :action="route('admin.posts.index')"
        :value="$search"
        :reset-url="route('admin.posts.index', array_filter(['type' => $type]))"
        placeholder="Cari judul, slug, kategori, atau isi..."
    >
        @if ($type)
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
    </x-admin.search-bar>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul</th>
                        <th class="px-5 py-3 font-semibold">Tipe</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Penulis</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr>
                            <td class="px-5 py-3.5 max-w-xs">
                                <p class="font-medium text-slate-800 line-clamp-2">{{ $post->title }}</p>
                                <p class="text-xs text-slate-500 mt-0.5 break-all">{{ $post->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 capitalize text-slate-600 whitespace-nowrap">{{ $post->type }}</td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $post->category ?: '-' }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $post->published_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $post->author?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.posts.destroy', $post)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">Belum ada konten yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($posts->hasPages())
        <div class="mt-5">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
