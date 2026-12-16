@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    <x-admin.page-header
        title="Manajemen Pengguna"
        description="Kelola akun admin dan editor portal. Hanya admin yang dapat mengakses halaman ini."
    >
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
            Tambah Pengguna
        </a>
    </x-admin.page-header>

    <x-admin.search-bar
        :action="route('admin.users.index')"
        :value="$search"
        placeholder="Cari nama, email, atau role..."
    />

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-page text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Role</th>
                        <th class="px-5 py-3 font-semibold">Dibuat</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-5 py-3.5 font-medium text-slate-800">
                                {{ $user->name }}
                                @if ($user->id === auth()->id())
                                    <span class="ml-1.5 inline-flex px-2 py-0.5 rounded-full bg-gold-soft text-amber-700 text-[11px] font-semibold">Anda</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 break-all">{{ $user->email }}</td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $user->isAdmin() ? 'bg-navy text-white' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $user->created_at?->locale('id')->translatedFormat('d M Y') }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-navy hover:border-gold hover:text-gold transition-colors">
                                        Edit
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <x-admin.delete-button :action="route('admin.users.destroy', $user)" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada pengguna yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="mt-5">
            {{ $users->links() }}
        </div>
    @endif
@endsection
