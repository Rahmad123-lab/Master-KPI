
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Departemen Kendali dan Pengukuran Jikong</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="font-sans antialiased bg-slate-100">

@php
    $user = auth()->user();

    $isAdmin = $user && $user->role === 'admin';

    $isDeputy = $user
        && $user->position === 'Deputy Department Head'
        && $user->nik === '28B09140472';

    $isSectionHead = $user
        && $user->position === 'Section Head';

    $panelTitle = match (true) {
        $isAdmin => 'Administrator Panel',
        $isDeputy => 'Deputy Department Head Panel',
        $isSectionHead => 'Section Head Panel',
        default => 'Employee Panel',
    };

    $dashboardRoute = $isAdmin
        ? 'admin.dashboard'
        : 'employee.dashboard';
@endphp

<div
    x-data="{ sidebarOpen: false }"
    class="min-h-screen"
>

    {{-- Mobile Sidebar Overlay --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main Content --}}
    <div class="min-h-screen lg:pl-72">

        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-8">

            {{-- Left: Mobile Toggle and Panel Identity --}}
            <div class="flex min-w-0 items-center gap-4">

                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="rounded-lg p-2 text-slate-600 transition hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 lg:hidden"
                    aria-label="Buka navigasi"
                    aria-controls="main-sidebar"
                    :aria-expanded="sidebarOpen.toString()"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />
                    </svg>
                </button>

                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-slate-800">
                        {{ $panelTitle }}
                    </p>

                    <p class="hidden text-xs text-slate-500 sm:block">
                        Kendali & Pengukuran - Power Station
                    </p>
                </div>
            </div>

            {{-- Right: User Identity --}}
            <div class="flex shrink-0 items-center gap-3">

                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-700">
                        {{ $user->name ?? 'Pengguna' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $user->nik ?? '' }}
                    </p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

            </div>
        </header>

        {{-- Page Heading --}}
        @isset($header)
            <div class="border-b border-slate-200 bg-white px-4 py-6 sm:px-8">
                <div class="mx-auto max-w-7xl">
                    {{ $header }}
                </div>
            </div>
        @endisset

        {{-- Page Content --}}
        <main class="min-h-[calc(100vh-5rem)] px-4 py-7 sm:px-8">

            <div class="mx-auto max-w-7xl">

                {{-- Flash Messages --}}
                @if(session('success'))
                    <div
                        role="alert"
                        class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700"
                    >
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div
                        role="alert"
                        class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                    >
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div
                        role="alert"
                        class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                    >
                        <p class="mb-2 font-semibold">
                            Terdapat kesalahan pada input:
                        </p>

                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Content --}}
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif

            </div>
        </main>

    </div>
</div>

@stack('scripts')

</body>
</html>
