@extends('layouts.app')

@section('title', 'Profil')
@section('meta_description', 'Profil Politeknik Negeri Banjarmasin: visi, misi, nilai, sejarah singkat, dan pimpinan institusi.')

@section('content')
    <section class="bg-navy text-white py-14 md:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                Profil Institusi
            </p>
            <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-4">Politeknik Negeri Banjarmasin</h1>
            <p class="text-slate-100 text-base md:text-lg max-w-3xl leading-relaxed">
                Mengenal lebih dekat visi, misi, nilai, dan perjalanan Poliban dalam menyelenggarakan pendidikan vokasi yang berkualitas.
            </p>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-10">
                <div class="bg-page border border-slate-200 rounded-xl p-7 md:p-8">
                    <div class="w-12 h-12 rounded-lg bg-gold-soft text-amber-700 flex items-center justify-center mb-5" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-gold font-semibold uppercase tracking-wide text-sm mb-2">Visi</p>
                    <h2 class="text-2xl font-bold text-navy mb-4">Arah Pengembangan Poliban</h2>
                    <p class="text-slate-600 leading-relaxed text-base md:text-lg">{{ $visi }}</p>
                </div>
                <div class="bg-navy text-white rounded-xl p-7 md:p-8">
                    <div class="w-12 h-12 rounded-lg bg-white/10 text-gold flex items-center justify-center mb-5" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-gold font-semibold uppercase tracking-wide text-sm mb-2">Misi</p>
                    <h2 class="text-2xl font-bold text-white mb-5">Komitmen Kami</h2>
                    <ul class="space-y-4">
                        @foreach ($misi as $item)
                            <li class="flex gap-3 text-slate-100 leading-relaxed">
                                <span class="mt-2 w-2 h-2 rounded-full bg-gold flex-shrink-0" aria-hidden="true"></span>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-page">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-title eyebrow="Nilai-Nilai" title="Nilai yang Kami Junjung" subtitle="Nilai-nilai ini menjadi landasan dalam pembelajaran, pelayanan, dan pengembangan institusi." align="center" />
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($nilai as $item)
                    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                        <div class="w-10 h-10 rounded-lg bg-gold-soft text-amber-700 flex items-center justify-center font-bold mb-4" aria-hidden="true">{{ $loop->iteration }}</div>
                        <h3 class="text-lg font-semibold text-navy mb-2">{{ $item['nama'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $item['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-start">
                <div>
                    <x-section-title eyebrow="Sejarah Singkat" title="Perjalanan Politeknik Negeri Banjarmasin" />
                    <div class="space-y-4 text-slate-600 leading-relaxed">
                        @foreach ($sejarah as $paragraf)
                            <p>{{ $paragraf }}</p>
                        @endforeach
                    </div>
                </div>
                <div class="bg-page border border-slate-200 rounded-xl p-7 md:p-8">
                    <h3 class="text-xl font-bold text-navy mb-5">Pimpinan Institusi</h3>
                    <div class="space-y-4">
                        @foreach ($pimpinan as $orang)
                            <div class="flex items-start gap-4 p-4 rounded-lg bg-white border border-slate-200">
                                <div class="w-10 h-10 rounded-full bg-navy text-gold flex items-center justify-center font-semibold flex-shrink-0" aria-hidden="true">
                                    {{ strtoupper(substr($orang['nama'], 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $orang['nama'] }}</p>
                                    <p class="text-sm text-slate-500">{{ $orang['jabatan'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
