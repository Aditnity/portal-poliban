@extends('layouts.admin')

@section('title', 'Galeri Kegiatan')

@section('content')
    <x-admin.page-header
        title="Galeri Kegiatan"
        description="Kelola dokumentasi kegiatan kampus yang tampil di beranda."
    >
        <a href="{{ route('admin.galleries.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Galeri
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.galleries.index')"
        :value="$search"
        placeholder="Cari judul, slug, kategori, atau deskripsi..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Gambar</th>
                        <th class="px-5 py-3 font-semibold">Judul</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Urutan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($galleries as $gallery)
                        <tr>
                            <td class="px-5 py-3.5">
                                <img src="{{ \App\Support\Media::url($gallery->image) ?? 'https://placehold.co/900x675/1e3a8a/ffffff?text=Galeri' }}" alt="{{ $gallery->title }}" class="h-14 w-24 rounded-lg object-cover border border-slate-200 bg-slate-100">
                            </td>
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="font-medium text-slate-800">{{ $gallery->title }}</p>
                                <p class="text-xs text-slate-500 break-all">{{ $gallery->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $gallery->category ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $gallery->sort_order }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $gallery->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.galleries.destroy', $gallery)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada galeri yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($galleries->hasPages())
        <div class="mt-5">
            {{ $galleries->links() }}
        </div>
    @endif
@endsection
