@extends('layouts.admin')

@section('title', 'Program Studi')

@section('content')
    <x-admin.page-header
        title="Program Studi"
        description="Kelola daftar program studi yang tampil di halaman publik."
    >
        <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Program Studi
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.study-programs.index')"
        :value="$search"
        placeholder="Cari nama, slug, jenjang, akreditasi, atau deskripsi..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Jenjang</th>
                        <th class="px-5 py-3 font-semibold">Akreditasi</th>
                        <th class="px-5 py-3 font-semibold">Urutan</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($programs as $program)
                        <tr>
                            <td class="px-5 py-3.5 max-w-sm">
                                <p class="font-medium text-slate-800">{{ $program->name }}</p>
                                <p class="text-xs text-slate-500 break-all">{{ $program->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $program->degree }}</td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $program->accreditation ?: '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $program->sort_order }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $program->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $program->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.study-programs.edit', $program) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    <x-admin.delete-button :action="route('admin.study-programs.destroy', $program)" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada program studi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($programs->hasPages())
        <div class="mt-5">
            {{ $programs->links() }}
        </div>
    @endif
@endsection
