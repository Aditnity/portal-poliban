@extends('layouts.admin')

@section('title', 'Tautan')

@section('content')
    <x-admin.page-header
        title="Tautan Sistem Informasi"
        description="Kelola tautan yang tampil pada kolom Sistem Informasi di footer."
    >
        <a href="{{ route('admin.site-links.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Tautan
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.site-links.index')"
        :value="$search"
        placeholder="Cari label atau URL..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Label</th>
                        <th class="px-5 py-3 font-semibold">URL</th>
                        <th class="px-5 py-3 font-semibold">Urutan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($links as $link)
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $link->label }}</td>
                            <td class="px-5 py-3.5 text-slate-600 break-all">{{ $link->url }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $link->sort_order }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $link->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $link->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.site-links.edit', $link) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.site-links.destroy', $link)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada tautan yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($links->hasPages())
        <div class="mt-5">
            {{ $links->links() }}
        </div>
    @endif
@endsection
