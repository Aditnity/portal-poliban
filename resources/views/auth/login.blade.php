<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1E3A8A">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin - Politeknik Negeri Banjarmasin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page text-slate-900">
    <div class="min-h-screen grid lg:grid-cols-2">
        <section class="hidden lg:flex flex-col justify-between bg-navy text-white p-10 xl:p-14">
            <a href="{{ route('home') }}" class="flex items-center gap-3 w-fit">
                <span class="w-11 h-11 rounded-lg bg-gold text-navy flex items-center justify-center font-bold text-lg" aria-hidden="true">P</span>
                <span class="leading-tight">
                    <span class="block font-bold text-lg tracking-wide">POLIBAN</span>
                    <span class="block text-sm text-slate-200">Politeknik Negeri Banjarmasin</span>
                </span>
            </a>

            <div class="max-w-md">
                <p class="inline-flex items-center gap-2 text-gold font-semibold tracking-wide uppercase text-sm mb-4">
                    <span class="w-8 h-0.5 bg-gold rounded-full" aria-hidden="true"></span>
                    Panel Admin
                </p>
                <h2 class="text-3xl xl:text-4xl font-bold leading-tight mb-4">Kelola konten portal institusi dengan mudah.</h2>
                <p class="text-slate-200 leading-relaxed">
                    Masuk untuk mengelola berita, pengumuman, profil, program studi, fasilitas, galeri kegiatan, testimoni, dan tautan sistem informasi.
                </p>
            </div>

            <p class="text-sm text-slate-300">&copy; {{ date('Y') }} Politeknik Negeri Banjarmasin</p>
        </section>

        <main class="flex items-center justify-center px-4 sm:px-6 py-10 sm:py-14">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="lg:hidden inline-flex items-center gap-2.5 mb-8">
                    <span class="w-10 h-10 rounded-lg bg-navy text-gold flex items-center justify-center font-bold" aria-hidden="true">P</span>
                    <span class="leading-tight">
                        <span class="block font-bold text-navy">POLIBAN</span>
                        <span class="block text-xs text-slate-500">Politeknik Negeri Banjarmasin</span>
                    </span>
                </a>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                    <h1 class="text-2xl sm:text-3xl font-bold text-navy mb-2">Masuk Admin</h1>
                    <p class="text-sm text-slate-600 mb-6">Gunakan akun admin atau editor yang terdaftar.</p>

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5" novalidate>
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email</label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="nama@poliban.ac.id"
                                   class="w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-navy focus:ring-navy/20' }}">
                            @error('email')
                                <p class="text-sm text-red-600 mt-2" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input id="password"
                                       :type="show ? 'text' : 'password'"
                                       type="password"
                                       name="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Masukkan kata sandi"
                                       class="w-full rounded-lg border px-3.5 py-2.5 pr-20 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 focus:border-navy focus:ring-navy/20' }}">
                                <button type="button"
                                        @click="show = !show"
                                        class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-slate-600 hover:text-navy"
                                        :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        x-text="show ? 'Sembunyikan' : 'Lihat'"></button>
                            </div>
                            @error('password')
                                <p class="text-sm text-red-600 mt-2" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <label for="remember" class="inline-flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                            <input id="remember"
                                   type="checkbox"
                                   name="remember"
                                   value="1"
                                   @checked(old('remember'))
                                   class="h-4 w-4 rounded border-slate-300 text-navy focus:ring-navy/30">
                            Ingat saya di perangkat ini
                        </label>

                        <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3 rounded-lg bg-navy text-white text-sm font-semibold hover:bg-navy-dark transition-colors">
                            Masuk
                        </button>
                    </form>
                </div>

                <p class="text-center text-sm text-slate-500 mt-6">
                    <a href="{{ route('home') }}" class="font-medium text-navy hover:text-gold">Kembali ke beranda</a>
                </p>
            </div>
        </main>
    </div>
</body>
</html>
