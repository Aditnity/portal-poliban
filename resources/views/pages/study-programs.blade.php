@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar program studi Politeknik Negeri Banjarmasin beserta jenjang dan akreditasinya.')

@section('content')
    <section class="bg-navy text-white py-14 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                Akademik
            </p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">Program Studi</h1>
            <p class="text-slate-100 text-base md:text-lg max-w-3xl leading-relaxed">
                Pilihan program studi vokasi yang dirancang untuk membekali mahasiswa dengan kompetensi terapan dan kesiapan kerja.
            </p>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title eyebrow="Daftar Program" title="Program Studi Poliban" subtitle="Temukan program studi yang sesuai dengan minat dan rencana karier Anda." />
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach ($programs as $program)
                    <x-program-card :program="$program" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
