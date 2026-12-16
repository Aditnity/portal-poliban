@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
    <x-admin.page-header
        :title="$testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni'"
        description="Testimoni aktif akan tampil di bagian testimoni beranda."
    >
        <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($testimonial->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <x-admin.input name="name" label="Nama" :value="$testimonial->name" required placeholder="Nama pemberi testimoni" />
                <x-admin.input name="role" label="Peran / Asal" :value="$testimonial->role" required placeholder="Contoh: Alumni Teknik Informatika" />
            </div>
            <x-admin.textarea name="quote" label="Kutipan" :value="$testimonial->quote" required rows="6" placeholder="Tulis testimoni" />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.image-field
                    name="photo"
                    label="Foto"
                    :current="\App\Support\Media::url($testimonial->photo)"
                    remove-field="remove_photo"
                    help="Format JPG, PNG, atau WEBP. Maksimal 2 MB."
                />
                <x-admin.input name="sort_order" label="Urutan" type="number" min="0" :value="$testimonial->sort_order ?? 0" />
                <x-admin.checkbox name="is_active" label="Aktifkan testimoni" :checked="$testimonial->is_active ?? true" />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $testimonial->exists ? 'Simpan Perubahan' : 'Simpan Testimoni' }}
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
