<x-guest-layout>

    <main class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-6">

        <div class="mx-auto w-full max-w-md">

            {{-- ==========================================
                 COMPANY BRANDING
            =========================================== --}}
            <header class="mb-6 text-center">

                {{-- WHW LOGO --}}
                <div class="mx-auto mb-3 flex items-center justify-center">
                    <img
                        src="{{ asset('images/whw-logo.png') }}"
                        alt="Logo PT Well Harvest Winning Alumina Refinery"
                        width="104"
                        height="104"
                        style="width: 104px; height: 104px; object-fit: contain;"
                        class="block"
                        fetchpriority="high"
                    >
                </div>

                {{-- COMPANY NAME --}}
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-red-700">
                    PT Well Harvest Winning Alumina Refinery
                </p>

                {{-- DEPARTMENT NAME --}}
                <h1 class="mt-2 text-lg font-extrabold leading-snug tracking-tight text-slate-900">
                    Departemen Kendali dan Pengukuran
                </h1>

                <p class="mt-1 text-xs font-medium text-slate-500">
                    Divisi Power Station 
                </p>

                <div class="mx-auto mt-3 h-1 w-10 rounded-full bg-red-700"></div>

            </header>


            {{-- ==========================================
                 LOGIN CARD
            =========================================== --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/60">

                {{-- CARD HEADER --}}
                <div class="border-b border-slate-100 px-6 py-5 sm:px-7">

                    <div class="flex items-center gap-3">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M15 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM5 20a7 7 0 0 1 14 0M19 8v6m-3-3h6"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Selamat Datang
                            </h2>

                            <p class="mt-0.5 text-xs text-slate-500">
                                Silakan masuk untuk melanjutkan.
                            </p>
                        </div>

                    </div>

                </div>


                {{-- SESSION STATUS --}}
                @if(session('status'))
                    <div class="px-6 pt-4 sm:px-7">
                        <x-auth-session-status
                            class="text-sm"
                            :status="session('status')"
                        />
                    </div>
                @endif


                {{-- GENERAL ERROR --}}
                @if($errors->has('nik'))
                    <div class="mx-6 mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 sm:mx-7">
                        <div class="flex items-start gap-2">
                            <svg
                                class="mt-0.5 h-4 w-4 shrink-0 text-red-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.8 3h15a2 2 0 0 0 1.8-3L13.7 3.9a2 2 0 0 0-3.4 0Z"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                            <div class="text-xs leading-relaxed text-red-700">
                                {{ $errors->first('nik') }}
                            </div>
                        </div>
                    </div>
                @endif


                {{-- LOGIN FORM --}}
                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="space-y-4 px-6 py-5 sm:px-7"
                >

                    @csrf


                    {{-- NIK FIELD --}}
                    <div>

                        <x-input-label
                            for="nik"
                            value="NIK Karyawan"
                            class="mb-2 text-xs font-bold text-slate-700"
                        />

                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6m-3-3h6"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>

                            <x-text-input
                                id="nik"
                                name="nik"
                                type="text"
                                :value="old('nik')"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Masukkan NIK karyawan"
                                class="block w-full rounded-xl border-slate-200 py-3 pl-11 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                            />

                        </div>

                        @if(!$errors->has('nik'))
                            <x-input-error
                                :messages="$errors->get('nik')"
                                class="mt-2"
                            />
                        @endif

                    </div>


                    {{-- PASSWORD FIELD --}}
                    <div>

                        <div class="mb-2 flex items-center justify-between">

                            <x-input-label
                                for="password"
                                value="Password"
                                class="text-xs font-bold text-slate-700"
                            />

                            @if(Route::has('password.request'))
                                <a
                                    href="{{ route('password.request') }}"
                                    class="text-xs font-semibold text-blue-600 transition hover:text-blue-800"
                                >
                                    Lupa password?
                                </a>
                            @endif

                        </div>


                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">
                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2Zm6 4v3"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </div>


                            <x-text-input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="block w-full rounded-xl border-slate-200 py-3 pl-11 pr-12 text-sm text-slate-800 placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                            />


                            {{-- TOGGLE PASSWORD --}}
                            <button
                                type="button"
                                id="togglePassword"
                                aria-label="Tampilkan password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-blue-600"
                            >

                                <svg
                                    id="eyeIcon"
                                    class="h-5 w-5"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="3"
                                        stroke-width="1.6"
                                    />
                                </svg>

                            </button>

                        </div>


                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>


                    {{-- REMEMBER ME --}}
                    <div class="flex items-center justify-between pt-1">

                        <label
                            for="remember_me"
                            class="inline-flex cursor-pointer items-center gap-2.5"
                        >

                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="h-4 w-4 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500"
                            >

                            <span class="text-xs font-medium text-slate-600">
                                Ingat saya
                            </span>

                        </label>

                    </div>


                    {{-- LOGIN BUTTON --}}
                    <button
                        type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-blue-700/25 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                    >

                        <span>Masuk ke Sistem</span>

                        <svg
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                d="M5 12h14m-6-6 6 6-6 6"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                    </button>

                </form>


                {{-- SECURITY NOTICE --}}
                <div class="border-t border-slate-100 bg-slate-50 px-6 py-3.5 sm:px-7">

                    <div class="flex items-start gap-2.5">

                        <svg
                            class="mt-0.5 h-4 w-4 shrink-0 text-slate-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                d="M12 3 4 6v5c0 5 3.5 8 8 10 4.5-2 8-5 8-10V6l-8-3Z"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                            <path
                                d="m9 12 2 2 4-4"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <p class="text-[11px] leading-relaxed text-slate-500">
                            Akses sistem ini hanya diperuntukkan bagi karyawan
                            yang memiliki akun resmi. Jaga kerahasiaan NIK
                            dan password Anda.
                        </p>

                    </div>

                </div>

            </section>


            {{-- ==========================================
                 FOOTER
            =========================================== --}}
            <footer class="mt-5 text-center">

                <p class="text-[11px] font-semibold text-slate-500">
                    KPI Management System
                </p>

                <p class="mt-1 text-[10px] text-slate-400">
                    © {{ date('Y') }} Departemen Kendali dan Pengukuran Jikong
                </p>

                <p class="mt-1 text-[10px] text-slate-400">
                    Power Station Division
                </p>

            </footer>

        </div>

    </main>


    {{-- ==========================================
         PASSWORD VISIBILITY
    =========================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const toggleButton = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (!toggleButton || !passwordInput || !eyeIcon) {
                return;
            }

            toggleButton.addEventListener('click', function () {

                const isPasswordHidden = passwordInput.type === 'password';

                passwordInput.type = isPasswordHidden ? 'text' : 'password';

                toggleButton.setAttribute(
                    'aria-label',
                    isPasswordHidden
                        ? 'Sembunyikan password'
                        : 'Tampilkan password'
                );

                toggleButton.setAttribute(
                    'aria-pressed',
                    isPasswordHidden ? 'true' : 'false'
                );

                if (isPasswordHidden) {

                    eyeIcon.innerHTML = `
                        <path
                            d="m3 3 18 18"
                            stroke-width="1.6"
                            stroke-linecap="round"
                        />
                        <path
                            d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                            stroke-width="1.6"
                            stroke-linecap="round"
                        />
                        <path
                            d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"
                            stroke-width="1.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    `;

                } else {

                    eyeIcon.innerHTML = `
                        <path
                            d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"
                            stroke-width="1.6"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                        <circle
                            cx="12"
                            cy="12"
                            r="3"
                            stroke-width="1.6"
                        />
                    `;

                }

            });

        });
    </script>

</x-guest-layout>
