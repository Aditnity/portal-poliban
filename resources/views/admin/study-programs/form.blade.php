@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Program Studi' : 'Tambah Program Studi')

@section('content')
    <x-admin.page-header
        :title="$program->exists ? 'Edit Program Studi' : 'Tambah Program Studi'"
        description="Data program studi aktif akan tampil di beranda dan halaman program studi."
    >
        <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $program->exists ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($program->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="name" label="Nama Program Studi" :value="$program->name" required placeholder="Contoh: Teknik Informatika" />
            <x-admin.input name="slug" label="Slug" :value="$program->slug" required help="Slug harus unik. Biarkan kosong untuk dibuat dari nama." placeholder="contoh: teknik-informatika" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-admin.input name="degree" label="Jenjang" :value="$program->degree" required placeholder="Contoh: D3 atau D4" />
                <x-admin.input name="accreditation" label="Akreditasi" :value="$program->accreditation" placeholder="Contoh: B atau Baik" />
            </div>

            <x-admin.textarea name="description" label="Deskripsi" :value="$program->description" required rows="5" placeholder="Deskripsi singkat program studi" />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="image"
                    label="Gambar"
                    :current="\App\Support\Media::url($program->image)"
                    remove-field="remove_image"
                    help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$program->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan program studi" :checked="$program->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $program->exists ? 'Simpan Perubahan' : 'Simpan Program Studi' }}
                </button>
                <a href="{{ route('admin.study-programs.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
