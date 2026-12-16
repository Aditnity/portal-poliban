@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')

@section('content')
    <x-admin.page-header
        :title="$facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas'"
        description="Fasilitas aktif akan tampil di halaman publik sesuai urutan."
    >
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($facility->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="name" label="Nama Fasilitas" :value="$facility->name" required placeholder="Contoh: Laboratorium Komputer" />
            <x-admin.input name="slug" label="Slug" :value="$facility->slug" required help="Slug harus unik. Biarkan kosong untuk dibuat dari nama." placeholder="contoh: laboratorium-komputer" />
            <x-admin.textarea name="description" label="Deskripsi" :value="$facility->description" required rows="5" placeholder="Deskripsi fasilitas" />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="image"
                    label="Gambar Fasilitas"
                    :current="\App\Support\Media::url($facility->image)"
                    remove-field="remove_image"
                    help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$facility->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan fasilitas" :checked="$facility->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $facility->exists ? 'Simpan Perubahan' : 'Simpan Fasilitas' }}
                </button>
                <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
