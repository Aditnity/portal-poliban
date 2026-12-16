@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Galeri' : 'Tambah Galeri')

@section('content')
    <x-admin.page-header
        :title="$gallery->exists ? 'Edit Galeri' : 'Tambah Galeri'"
        description="Galeri aktif akan tampil di bagian galeri kegiatan pada beranda."
    >
        <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($gallery->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="title" label="Judul" :value="$gallery->title" required placeholder="Judul kegiatan" />
            <x-admin.input name="slug" label="Slug" :value="$gallery->slug" required help="Slug harus unik. Biarkan kosong untuk dibuat dari judul." placeholder="contoh: workshop-kewirausahaan" />
            <x-admin.input name="category" label="Kategori" :value="$gallery->category" placeholder="Contoh: Kegiatan, Prestasi, Praktik" />
            <x-admin.textarea name="description" label="Deskripsi" :value="$gallery->description" rows="4" placeholder="Deskripsi singkat kegiatan" />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="image"
                    label="Gambar Kegiatan"
                    :current="\App\Support\Media::url($gallery->image)"
                    :required="! $gallery->exists"
                    help="{{ $gallery->exists ? 'Biarkan kosong bila tidak mengganti gambar.' : 'Wajib diisi. Format JPG, PNG, atau WEBP. Maksimal 2 MB.' }}"
                />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$gallery->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan galeri" :checked="$gallery->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $gallery->exists ? 'Simpan Perubahan' : 'Simpan Galeri' }}
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
