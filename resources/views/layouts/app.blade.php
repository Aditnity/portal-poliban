<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin - informasi profil, program studi, fasilitas, dan berita kampus.')">
    <meta name="theme-color" content="#1E3A8A">
    <title>@yield('title', 'Portal Resmi') - Politeknik Negeri Banjarmasin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-page text-slate-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:rounded-lg focus:bg-gold focus:px-4 focus:py-2 focus:font-semibold focus:text-navy focus:shadow-md">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
