@extends('layouts.admin')

@section('title', 'Fasilitas')

@section('content')
    <x-admin.page-header
        title="Fasilitas"
        description="Kelola fasilitas kampus yang tampil di beranda dan halaman fasilitas."
    >
        <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Fasilitas
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.facilities.index')"
        :value="$search"
        placeholder="Cari nama, slug, atau deskripsi fasilitas..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Gambar</th>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Urutan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($facilities as $facility)
                        <tr>
                            <td class="px-5 py-3.5">
                                @php $image = \App\Support\Media::url($facility->image); @endphp
                                @if ($image)
                                    <img src="{{ $image }}" alt="{{ $facility->name }}" class="h-14 w-24 rounded-lg object-cover border border-slate-200 bg-slate-100">
                                @else
                                    <span class="text-xs text-slate-400">Tanpa gambar</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="font-medium text-slate-800">{{ $facility->name }}</p>
                                <p class="text-xs text-slate-500 break-all">{{ $facility->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $facility->sort_order }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $facility->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $facility->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.facilities.edit', $facility) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.facilities.destroy', $facility)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada fasilitas yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($facilities->hasPages())
        <div class="mt-5">
            {{ $facilities->links() }}
        </div>
    @endif
@endsection
