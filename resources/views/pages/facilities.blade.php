@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas kampus Politeknik Negeri Banjarmasin: laboratorium, bengkel, perpustakaan, aula, dan ruang pendukung kegiatan mahasiswa.')

@section('content')
    <section class="bg-navy text-white py-14 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                Sarana Kampus
            </p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">Fasilitas Kampus</h1>
            <p class="text-slate-100 text-base md:text-lg max-w-3xl leading-relaxed">
                Fasilitas praktik dan ruang belajar yang dirancang untuk mendukung pembelajaran vokasi yang relevan dengan kebutuhan dunia kerja.
            </p>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title eyebrow="Daftar Fasilitas" title="Sarana dan Prasarana Pendukung" subtitle="Lingkungan belajar yang lengkap untuk mendukung praktik, riset terapan, dan kegiatan kemahasiswaan." />
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach ($facilities as $facility)
                    <x-facility-card :facility="$facility" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
