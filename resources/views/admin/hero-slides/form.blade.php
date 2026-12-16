@extends('layouts.admin')

@section('title', $slide->exists ? 'Edit Hero Slide' : 'Tambah Hero Slide')

@section('content')
    <x-admin.page-header
        :title="$slide->exists ? 'Edit Hero Slide' : 'Tambah Hero Slide'"
        description="Slide aktif ditampilkan di beranda sesuai urutan."
    >
        <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $slide->exists ? route('admin.hero-slides.update', $slide) : route('admin.hero-slides.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($slide->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="eyebrow" label="Eyebrow" :value="$slide->eyebrow" placeholder="Contoh: Selamat Datang di Poliban" />
            <x-admin.input name="title" label="Judul" :value="$slide->title" required placeholder="Tulis judul slide" />
            <x-admin.textarea name="description" label="Deskripsi" :value="$slide->description" rows="4" placeholder="Deskripsi singkat slide" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.input name="button_text" label="Teks Tombol" :value="$slide->button_text" placeholder="Contoh: Lihat Fasilitas" />
                <x-admin.input name="button_url" label="URL Tombol" :value="$slide->button_url" placeholder="/program-studi atau https://..." help="Boleh berupa path relatif atau URL lengkap." />
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="image"
                    label="Gambar Slide"
                    :current="\App\Support\Media::url($slide->image)"
                    remove-field="remove_image"
                    help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$slide->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan slide" :checked="$slide->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $slide->exists ? 'Simpan Perubahan' : 'Simpan Slide' }}
                </button>
                <a href="{{ route('admin.hero-slides.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
