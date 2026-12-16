@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <x-admin.page-header
        title="Dashboard"
        :description="'Selamat datang kembali, '.auth()->user()->name.'.'"
    >
        <a href="{{ route('admin.posts.create', ['type' => 'berita']) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Berita
        </a>
        <a href="{{ route('admin.posts.create', ['type' => 'pengumuman']) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-navy text-navy text-sm font-semibold hover:bg-navy hover:text-white transition-colors">
            Tambah Pengumuman
        </a>
    </x-admin.page-header>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <p class="text-sm text-slate-500 mb-1">Total Berita &amp; Pengumuman</p>
            <p class="text-3xl font-bold text-navy">{{ $postsCount }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <p class="text-sm text-slate-500 mb-1">Sudah Dipublikasikan</p>
            <p class="text-3xl font-bold text-navy">{{ $publishedPostsCount }}</p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Program Studi</p>
                <p class="text-3xl font-bold text-navy">{{ $programsCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Fasilitas</p>
                <p class="text-3xl font-bold text-navy">{{ $facilitiesCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Galeri Kegiatan</p>
                <p class="text-3xl font-bold text-navy">{{ $galleriesCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Hero Slider</p>
                <p class="text-3xl font-bold text-navy">{{ $heroSlidesCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Testimoni</p>
                <p class="text-3xl font-bold text-navy">{{ $testimonialsCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Tautan Sistem Informasi</p>
                <p class="text-3xl font-bold text-navy">{{ $siteLinksCount }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500 mb-1">Pengguna</p>
                <p class="text-3xl font-bold text-navy">{{ $usersCount }}</p>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
            <h2 class="font-semibold text-navy">Konten Terbaru</h2>
            <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-navy hover:text-gold">Lihat semua</a>
        </div>

        @if ($recentPosts->isEmpty())
            <p class="px-5 py-8 text-sm text-slate-500 text-center">Belum ada konten berita atau pengumuman.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Judul</th>
                            <th class="px-5 py-3 font-semibold">Tipe</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Diperbarui</th>
                            <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($recentPosts as $post)
                            <tr>
                                <td class="px-5 py-3.5 font-medium text-slate-800 max-w-sm">
                                    <span class="line-clamp-2">{{ $post->title }}</span>
                                </td>
                                <td class="px-5 py-3.5 capitalize text-slate-600 whitespace-nowrap">{{ $post->type }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $post->status === \App\Models\Post::STATUS_PUBLISHED ? 'Terbit' : 'Draf' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $post->updated_at?->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-semibold text-navy hover:text-gold">Edit</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
