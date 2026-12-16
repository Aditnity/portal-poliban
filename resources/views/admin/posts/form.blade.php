@extends('layouts.admin')

@section('title', $post->exists ? 'Edit Konten' : 'Tambah Konten')

@section('content')
    <x-admin.page-header
        :title="$post->exists ? 'Edit Konten' : 'Tambah Konten'"
        description="Lengkapi data berita atau pengumuman. Kolom bertanda * wajib diisi."
    >
        <a href="{{ route('admin.posts.index', array_filter(['type' => $post->type])) }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.select
                    name="type"
                    label="Tipe Konten"
                    :options="['berita' => 'Berita', 'pengumuman' => 'Pengumuman']"
                    :selected="$post->type"
                    required
                />

                <x-admin.input
                    name="title"
                    label="Judul"
                    :value="$post->title"
                    required
                    placeholder="Tulis judul konten"
                />

                <x-admin.input
                    name="slug"
                    label="Slug"
                    :value="$post->slug"
                    required
                    help="Gunakan huruf kecil, angka, dan tanda hubung. Biarkan sesuai judul atau sesuaikan bila perlu."
                    placeholder="contoh: judul-konten"
                />

                <x-admin.input
                    name="category"
                    label="Kategori"
                    :value="$post->category"
                    placeholder="Contoh: Kampus, Prestasi, Pengumuman"
                />

                <x-admin.textarea
                    name="excerpt"
                    label="Ringkasan"
                    :value="$post->excerpt"
                    rows="3"
                    help="Tampil pada kartu berita dan meta deskripsi. Maksimal 1000 karakter."
                />

                <x-admin.textarea
                    name="content"
                    label="Isi Konten"
                    :value="$post->content"
                    required
                    rows="12"
                    help="Pisahkan paragraf dengan baris kosong."
                />
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="image"
                    label="Gambar Utama"
                    :current="\App\Support\Media::url($post->image)"
                    remove-field="remove_image"
                    help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                />

                <x-admin.select
                    name="status"
                    label="Status"
                    :options="['draft' => 'Draf', 'published' => 'Terbit']"
                    :selected="$post->status"
                    required
                />

                <x-admin.input
                    name="published_at"
                    label="Tanggal Terbit"
                    type="datetime-local"
                    :value="$post->published_at?->format('Y-m-d\TH:i')"
                    help="Jika dikosongkan saat status Terbit, sistem mengisi waktu saat ini."
                />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $post->exists ? 'Simpan Perubahan' : 'Simpan Konten' }}
                </button>
                <a href="{{ route('admin.posts.index', array_filter(['type' => $post->type])) }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
