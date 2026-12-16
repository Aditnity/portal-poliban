@extends('layouts.admin')

@php
    $meta = $page->meta ?? [];
    $slug = old('slug', $page->slug);
    $isSambutan = $slug === 'sambutan';
    $isProfil = $slug === 'profil';

    $misiText = implode("\n", collect($meta['misi'] ?? [])->filter(fn ($item) => is_string($item))->all());

    $nilaiText = collect($meta['nilai'] ?? [])
        ->filter(fn ($item) => is_array($item))
        ->map(fn (array $item) => trim(($item['nama'] ?? '').' | '.($item['deskripsi'] ?? '')))
        ->filter()
        ->implode("\n");

    $sejarahText = implode("\n\n", collect($meta['sejarah'] ?? [])->filter(fn ($item) => is_string($item))->all());

    $pimpinanText = collect($meta['pimpinan'] ?? [])
        ->filter(fn ($item) => is_array($item))
        ->map(fn (array $item) => trim(($item['nama'] ?? '').' | '.($item['jabatan'] ?? '')))
        ->filter()
        ->implode("\n");
@endphp

@section('title', $page->exists ? 'Edit Halaman' : 'Tambah Halaman')

@section('content')
    <x-admin.page-header
        :title="$page->exists ? 'Edit Halaman' : 'Tambah Halaman'"
        description="Slug sambutan dan profil mengaktifkan kolom konten khusus pada halaman publik."
    >
        <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if ($page->exists)
            @method('PUT')
        @endif

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.input name="title" label="Judul Halaman" :value="$page->title" required placeholder="Contoh: Sambutan Pimpinan" />
                <x-admin.input name="slug" label="Slug" :value="$page->slug" required help="Gunakan 'sambutan' atau 'profil' untuk konten khusus." placeholder="contoh: sambutan" />
            </div>

            <x-admin.textarea
                name="content"
                label="Konten / Visi"
                :value="$page->content"
                rows="7"
                help="Untuk halaman profil, isi ini menjadi teks Visi. Untuk halaman sambutan, pisahkan paragraf dengan baris kosong."
            />

            <x-admin.checkbox name="is_published" label="Terbitkan halaman" :checked="$page->is_published ?? true" />
        </div>

        @if ($isSambutan)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-navy mb-1">Konten Sambutan Pimpinan</h2>
                <p class="text-sm text-slate-500 mb-5">Data ini tampil pada bagian sambutan di beranda.</p>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
                    <div class="lg:col-span-2 space-y-5">
                        <x-admin.input name="nama" label="Nama Pimpinan" :value="$meta['nama'] ?? null" placeholder="Nama lengkap dan gelar" />
                        <x-admin.input name="jabatan" label="Jabatan" :value="$meta['jabatan'] ?? null" placeholder="Contoh: Direktur Politeknik Negeri Banjarmasin" />
                        <x-admin.textarea name="kutipan" label="Kutipan" :value="$meta['kutipan'] ?? null" rows="3" placeholder="Kutipan singkat pimpinan" />
                    </div>
                    <div>
                        <x-admin.image-field
                            name="foto"
                            label="Foto Pimpinan"
                            :current="\App\Support\Media::url($meta['foto'] ?? null)"
                            remove-field="remove_foto"
                            help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                        />
                    </div>
                </div>
            </div>
        @elseif ($isProfil)
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6">
                <h2 class="font-semibold text-navy mb-1">Konten Profil Institusi</h2>
                <p class="text-sm text-slate-500 mb-5">Data ini tampil pada halaman profil publik.</p>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <x-admin.textarea
                        name="misi"
                        label="Misi"
                        :value="$misiText"
                        rows="6"
                        help="Satu poin misi per baris."
                    />
                    <x-admin.textarea
                        name="sejarah"
                        label="Sejarah Singkat"
                        :value="$sejarahText"
                        rows="6"
                        help="Pisahkan paragraf dengan baris kosong."
                    />
                    <x-admin.textarea
                        name="nilai"
                        label="Nilai-Nilai"
                        :value="$nilaiText"
                        rows="5"
                        help="Satu nilai per baris dengan format: Nama | Deskripsi"
                    />
                    <x-admin.textarea
                        name="pimpinan"
                        label="Pimpinan Institusi"
                        :value="$pimpinanText"
                        rows="5"
                        help="Satu pimpinan per baris dengan format: Nama | Jabatan"
                    />
                </div>
            </div>
        @else
            <div class="rounded-xl border border-amber-200 bg-gold-soft/50 px-4 py-3 text-sm text-amber-800">
                Halaman dengan slug selain <span class="font-semibold">sambutan</span> dan <span class="font-semibold">profil</span> hanya menampilkan judul dan konten umum.
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row gap-3">
            <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                {{ $page->exists ? 'Simpan Perubahan' : 'Simpan Halaman' }}
            </button>
            <a href="{{ route('admin.pages.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                Batal
            </a>
        </div>
    </form>
@endsection
