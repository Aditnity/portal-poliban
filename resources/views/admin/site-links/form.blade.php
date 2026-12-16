@extends('layouts.admin')

@section('title', $link->exists ? 'Edit Tautan' : 'Tambah Tautan')

@section('content')
    <x-admin.page-header
        :title="$link->exists ? 'Edit Tautan' : 'Tambah Tautan'"
        description="Tautan aktif ditampilkan di footer halaman publik sesuai urutan."
    >
        <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $link->exists ? route('admin.site-links.update', $link) : route('admin.site-links.store') }}"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($link->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="label" label="Label" :value="$link->label" required placeholder="Contoh: SIAKAD" />
            <x-admin.input name="url" label="URL" :value="$link->url" required placeholder="https://siakad.poliban.ac.id atau #" help="Gunakan URL lengkap atau path yang valid." />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$link->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan tautan" :checked="$link->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $link->exists ? 'Simpan Perubahan' : 'Simpan Tautan' }}
                </button>
                <a href="{{ route('admin.site-links.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
