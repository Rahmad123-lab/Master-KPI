@php
    $user = auth()->user();

    /*
    |--------------------------------------------------------------------------
    | IDENTIFIKASI ROLE DAN KEWENANGAN
    |--------------------------------------------------------------------------
    */

    $isAdmin = $user && $user->isAdmin();

    $isSectionHead = $user && $user->isKpiSectionHead();

    $isDeputy = $user && $user->isKpiDeputyApprover();

    $isEmployee = $user
        && $user->isEmployee()
        && ! $isSectionHead
        && ! $isDeputy;

    $roleLabel = match (true) {
        $isAdmin => 'Administrator',
        $isDeputy => 'Deputy Department Head',
        $isSectionHead => 'Section Head',
        default => 'Karyawan',
    };

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ROUTE
    |--------------------------------------------------------------------------
    */

    $dashboardRoute = $isAdmin
        ? 'admin.dashboard'
        : 'employee.dashboard';

    /*
    |--------------------------------------------------------------------------
    | NAVIGATION STYLE
    |--------------------------------------------------------------------------
    */

    $navClass = 'flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition duration-200';

    $activeClass = 'bg-blue-600 text-white shadow-lg shadow-blue-950/20';

    $inactiveClass = 'text-slate-300 hover:bg-white/10 hover:text-white';

@endphp


<aside
    id="main-sidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#172B4D] text-white transition-transform duration-300 lg:translate-x-0"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
>

    {{-- ======================================================
         BRAND
    ======================================================= --}}
    <div class="flex h-20 shrink-0 items-center gap-3 border-b border-white/10 px-6">

        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-500/20">
            <svg class="h-7 w-7 text-blue-300"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.7"
                      d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z"/>

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.7"
                      d="m4.5 7.5 7.5 4.3 7.5-4.3M12 12v8.5M8 5.3l8 4.5"/>
            </svg>
        </div>

        <div class="min-w-0">
            <h1 class="text-sm font-bold tracking-wide">
                DEPARTEMEN
            </h1>

            <p class="text-xs font-semibold text-blue-300">
                KENDALI & PENGUKURAN
            </p>

            <p class="text-xs text-slate-400">
                Power Station
            </p>
        </div>

        {{-- Close Mobile Sidebar --}}
        <button
            @click="sidebarOpen = false"
            class="ml-auto rounded-lg p-2 text-slate-400 hover:bg-white/10 lg:hidden"
            type="button"
        >
            <svg class="h-5 w-5"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>

    </div>


    {{-- ======================================================
         USER INFORMATION
    ======================================================= --}}
    <div class="mx-4 mt-6 shrink-0 rounded-xl bg-white/5 p-4">

        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-500 text-sm font-bold">
                {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">
                    {{ $user->name ?? 'Pengguna' }}
                </p>

                <p class="text-xs text-slate-400">
                    {{ $roleLabel }}
                </p>
            </div>

        </div>

    </div>


    {{-- ======================================================
         NAVIGATION
    ======================================================= --}}
    <nav class="mt-7 flex-1 space-y-2 overflow-y-auto px-4 pb-4">

        {{-- MAIN MENU --}}
        <p class="mb-3 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
            Main Menu
        </p>


        {{-- ==================================================
             DASHBOARD
        =================================================== --}}
        <a href="{{ route($dashboardRoute) }}"
           class="{{ $navClass }} {{ request()->routeIs('admin.dashboard', 'employee.dashboard') ? $activeClass : $inactiveClass }}">

            <svg class="h-5 w-5 shrink-0"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M3 10.5 12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6"/>
            </svg>

            Dashboard
        </a>


        {{-- ==================================================
             ADMINISTRATOR
        =================================================== --}}
        @if($isAdmin)

            {{-- MANAGEMENT --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Manajemen Karyawan
            </p>

            {{-- Data Karyawan --}}
            <a href="{{ route('admin.employees.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('admin.employees.index', 'admin.employees.show', 'admin.employees.edit') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm6-3h6m-3-3v6"/>
                </svg>

                Data Karyawan
            </a>

            {{-- Tambah Karyawan --}}
            <a href="{{ route('admin.employees.create') }}"
               class="{{ $navClass }} {{ request()->routeIs('admin.employees.create') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 5v14m-7-7h14"/>
                </svg>

                Tambah Karyawan
            </a>

            {{-- Import Excel --}}
            <a href="{{ route('admin.employees.import') }}"
               class="{{ $navClass }} {{ request()->routeIs('admin.employees.import*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 16V4m0 0L7 9m5-5 5 5M4 16v4h16v-4"/>
                </svg>

                Import Excel
            </a>


            {{-- MASTER KPI --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Master KPI
            </p>

            {{-- Master Indikator --}}
            <a href="{{ route('admin.kpi-indicators.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('admin.kpi-indicators.*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>

                Master Indikator KPI
            </a>

            {{-- Periode KPI --}}
            <a href="{{ route('admin.kpi-periods.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('admin.kpi-periods.*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2Z"/>
                </svg>

                Periode KPI
            </a>


        {{-- ==================================================
             DEPUTY DEPARTMENT HEAD
        =================================================== --}}
        @elseif($isDeputy)

            {{-- REVIEW & APPROVAL --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Review & Approval
            </p>

            {{-- Persetujuan KPI --}}
            <a href="{{ route('kpi-assessments.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('kpi-assessments.*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M9 11l3 3L22 4M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>

                Persetujuan KPI
            </a>


            {{-- MONITORING --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Monitoring
            </p>

            {{-- Monitoring KPI --}}
            <a href="{{ route('monitoring-kpi.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('monitoring-kpi.*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                </svg>

                Monitoring KPI
            </a>


        {{-- ==================================================
             SECTION HEAD
        =================================================== --}}
        @elseif($isSectionHead)

            {{-- KPI MANAGEMENT --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                Pengelolaan KPI
            </p>

            {{-- Penilaian KPI --}}
            <a href="{{ route('kpi-assessments.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('kpi-assessments.*') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M9 5H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-4M9 5a3 3 0 0 1 6 0v2H9V5Zm0 7h6m-6 4h6"/>
                </svg>

                Penilaian KPI
            </a>


        {{-- ==================================================
             KARYAWAN
        =================================================== --}}
        @else

            {{-- KPI SAYA --}}
            <p class="mb-3 mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-slate-400">
                KPI Saya
            </p>

            {{-- Penilaian Saya --}}
            <a href="{{ route('employee.kpi.index') }}"
               class="{{ $navClass }} {{ request()->routeIs('employee.kpi.index', 'employee.kpi.show') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>

                Penilaian Saya
            </a>

            {{-- Riwayat KPI --}}
            <a href="{{ route('employee.kpi.history') }}"
               class="{{ $navClass }} {{ request()->routeIs('employee.kpi.history') ? $activeClass : $inactiveClass }}">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 8v4l3 2m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>

                Riwayat KPI
            </a>

        @endif

    </nav>


    {{-- ======================================================
         FOOTER
    ======================================================= --}}
    <div class="shrink-0 border-t border-white/10 p-4">

        {{-- Profil --}}
        <a href="{{ route('profile.edit') }}"
           class="mb-2 flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition
           {{ request()->routeIs('profile.*') ? $activeClass : $inactiveClass }}">

            <svg class="h-5 w-5 shrink-0"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.8"
                      d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/>
            </svg>

            Profil Saya
        </a>


        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-sm text-slate-300 transition hover:bg-red-500/10 hover:text-red-300">

                <svg class="h-5 w-5 shrink-0"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M15 17l5-5-5-5M20 12H9m4 5v1a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-1"/>
                </svg>

                Keluar
            </button>
        </form>


        {{-- Footer Copyright --}}
        <p class="mt-3 text-center text-[10px] text-slate-500">
            KPI Kendali & Pengukuran - Power Station &copy; {{ date('Y') }}
        </p>

    </div>

</aside>
