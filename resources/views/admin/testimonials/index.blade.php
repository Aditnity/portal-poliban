@extends('layouts.admin')

@section('title', 'Testimoni')

@section('content')
    <x-admin.page-header
        title="Testimoni"
        description="Kelola testimoni alumni, mahasiswa, dan mitra yang tampil di beranda."
    >
        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Testimoni
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.testimonials.index')"
        :value="$search"
        placeholder="Cari nama, peran, atau kutipan..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Foto</th>
                        <th class="px-5 py-3 font-semibold">Nama &amp; Peran</th>
                        <th class="px-5 py-3 font-semibold">Kutipan</th>
                        <th class="px-5 py-3 font-semibold">Urutan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($testimonials as $testimonial)
                        <tr>
                            <td class="px-5 py-3.5">
                                @php $photo = \App\Support\Media::url($testimonial->photo); @endphp
                                @if ($photo)
                                    <img src="{{ $photo }}" alt="{{ $testimonial->name }}" class="h-12 w-12 rounded-full object-cover border border-slate-200 bg-slate-100">
                                @else
                                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-navy text-gold text-sm font-semibold">{{ strtoupper(substr($testimonial->name, 0, 1)) }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <p class="font-medium text-slate-800">{{ $testimonial->name }}</p>
                                <p class="text-xs text-slate-500">{{ $testimonial->role }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 max-w-sm">
                                <span class="line-clamp-2">{{ $testimonial->quote }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $testimonial->sort_order }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $testimonial->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.testimonials.destroy', $testimonial)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada testimoni yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($testimonials->hasPages())
        <div class="mt-5">
            {{ $testimonials->links() }}
        </div>
    @endif
@endsection
