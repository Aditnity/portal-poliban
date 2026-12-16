@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
    <x-admin.page-header
        :title="$user->exists ? 'Edit Pengguna' : 'Tambah Pengguna'"
        description="Akun admin dapat mengelola seluruh modul, sedangkan editor hanya berita dan pengumuman."
    >
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
            Kembali
        </a>
    </x-admin.page-header>

    @include('admin.partials.errors')

    <form method="POST"
          action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
            <x-admin.input name="name" label="Nama" :value="$user->name" required placeholder="Nama lengkap" autocomplete="name" />
            <x-admin.input name="email" label="Email" type="email" :value="$user->email" required placeholder="nama@poliban.ac.id" autocomplete="email" />
            <x-admin.select
                name="role"
                label="Role"
                :options="['editor' => 'Editor (hanya berita dan pengumuman)', 'admin' => 'Admin (semua modul)']"
                :selected="$user->role"
                required
            />
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 space-y-5">
                <x-admin.input
                    name="password"
                    label="Kata Sandi"
                    type="password"
                    :required="! $user->exists"
                    :help="$user->exists ? 'Kosongkan bila tidak ingin mengganti kata sandi. Minimal 8 karakter.' : 'Minimal 8 karakter.'"
                    placeholder="••••••••"
                    autocomplete="new-password"
                />
                <x-admin.input
                    name="password_confirmation"
                    label="Konfirmasi Kata Sandi"
                    type="password"
                    :required="! $user->exists"
                    placeholder="••••••••"
                    autocomplete="new-password"
                />
            </div>

            <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row lg:flex-col gap-3">
                <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                    {{ $user->exists ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-medium text-slate-700 hover:border-gold hover:text-gold">
                    Batal
                </a>
            </div>
        </div>
    </form>
@endsection
