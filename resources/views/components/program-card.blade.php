@props(['program'])

<article class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 md:p-7 flex flex-col hover:shadow-md transition-shadow">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-navy text-white text-xs font-semibold tracking-wide">{{ $program->degree }}</span>
        <span class="text-xs font-medium text-amber-700 bg-gold-soft px-3 py-1 rounded-full">Akreditasi {{ $program->accreditation ?: '-' }}</span>
    </div>
    <div class="w-12 h-12 rounded-lg bg-navy/5 text-navy flex items-center justify-center mb-4" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" /></svg>
    </div>
    <h3 class="text-lg md:text-xl font-semibold text-navy mb-3 leading-snug">{{ $program->name }}</h3>
    <p class="text-sm text-slate-600 leading-relaxed flex-1">{{ $program->description }}</p>
</article>
