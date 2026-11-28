<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Departemen Kendali dan Pengukuran Jikong') }}</title>

    <meta name="description"
          content="Sistem Manajemen Penilaian KPI Departemen Kendali dan Pengukuran Jikong.">

    <meta name="theme-color" content="#f8fafc">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap"
          rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans antialiased text-slate-900">

    <main class="min-h-screen">
        {{ $slot }}
    </main>

</body>
</html>
