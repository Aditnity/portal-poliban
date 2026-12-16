@extends('layouts.admin')

@section('title', 'Halaman')

@section('content')
    <x-admin.page-header
        title="Halaman"
        description="Kelola halaman sambutan pimpinan, profil/visi-misi, dan halaman lainnya."
    >
        <a href="{{ route('admin.pages.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Halaman
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.pages.index')"
        :value="$search"
        placeholder="Cari judul, slug, atau isi halaman..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Diperbarui</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pages as $page)
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $page->title }}</td>
                            <td class="px-5 py-3.5 text-slate-600 break-all">{{ $page->slug }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $page->is_published ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $page->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $page->updated_at?->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.pages.edit', $page) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.pages.destroy', $page)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada halaman yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($pages->hasPages())
        <div class="mt-5">
            {{ $pages->links() }}
        </div>
    @endif
@endsection
