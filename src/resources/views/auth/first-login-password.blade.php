<x-guest-layout>

    <main class="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-8">

        <div class="mx-auto w-full max-w-md">

            {{-- ==========================================
                 COMPANY BRANDING
            =========================================== --}}
            <header class="mb-6 text-center">

                <div class="mx-auto mb-3 flex h-[90px] w-[90px] items-center justify-center">
                    <img
                        src="{{ asset('images/whw-logo.png') }}"
                        alt="Logo PT Well Harvest Winning Alumina Refinery"
                        width="90"
                        height="90"
                        class="h-full w-full object-contain"
                        fetchpriority="high"
                    >
                </div>

                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-red-700">
                    PT Well Harvest Winning Alumina Refinery
                </p>

                <h1 class="mt-2 text-lg font-extrabold leading-snug text-slate-900">
                    Departemen Kendali dan Pengukuran
                </h1>

                <p class="mt-1 text-xs font-medium text-slate-500">
                    Jikong — Power Station Division
                </p>

                <div class="mx-auto mt-3 h-1 w-10 rounded-full bg-red-700"></div>

            </header>


            {{-- ==========================================
                 CHANGE PASSWORD CARD
            =========================================== --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-200/60">

                {{-- CARD HEADER --}}
                <div class="border-b border-slate-100 px-6 py-5 sm:px-7">

                    <div class="flex items-center gap-3">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">

                            <svg
                                class="h-6 w-6"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-7a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7a2 2 0 0 0 2 2Zm10-11V7a4 4 0 0 0-8 0v3h8Z"
                                    stroke-width="1.7"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">
                                Ganti Password Pertama Kali
                            </h2>

                            <p class="mt-1 text-xs leading-relaxed text-slate-500">
                                Perbarui password awal untuk mengamankan akun Anda.
                            </p>
                        </div>

                    </div>

                </div>


                {{-- SECURITY INFORMATION --}}
                <div class="mx-6 mt-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 sm:mx-7">

                    <svg
                        class="mt-0.5 h-5 w-5 shrink-0 text-amber-600"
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

                    <div>
                        <p class="text-xs font-bold text-amber-800">
                            Perhatian Keamanan
                        </p>

                        <p class="mt-1 text-[11px] leading-relaxed text-amber-700">
                            Anda diwajibkan mengganti password awal sebelum dapat mengakses sistem.
                            Gunakan password yang kuat dan tidak mudah ditebak.
                        </p>
                    </div>

                </div>


                {{-- VALIDATION ERRORS --}}
                @if($errors->any())
                    <div class="mx-6 mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 sm:mx-7">

                        <div class="flex items-start gap-2">

                            <svg
                                class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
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

                            <div>
                                <p class="text-xs font-bold text-red-700">
                                    Terdapat kesalahan
                                </p>

                                <ul class="mt-1 list-inside list-disc space-y-1 text-xs text-red-600">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>

                    </div>
                @endif


                {{-- ==========================================
                     CHANGE PASSWORD FORM
                =========================================== --}}
                <form
                    method="POST"
                    action="{{ route('first-password.update') }}"
                    class="space-y-4 px-6 py-5 sm:px-7"
                >

                    @csrf
                    @method('PUT')


                    {{-- CURRENT PASSWORD --}}
                    <div>

                        <label
                            for="current_password"
                            class="mb-2 block text-xs font-bold text-slate-700"
                        >
                            Password Awal
                            <span class="text-red-600">*</span>
                        </label>

                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">

                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2Zm5 4v3"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>

                            </div>

                            <input
                                id="current_password"
                                name="current_password"
                                type="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password awal"
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-12 text-sm text-slate-800 placeholder:text-slate-400 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            >

                            <button
                                type="button"
                                data-toggle-password="current_password"
                                aria-label="Tampilkan password awal"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-blue-600"
                            >
                                <svg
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
                                    <circle cx="12" cy="12" r="3" stroke-width="1.6"/>
                                </svg>
                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('current_password')"
                            class="mt-2"
                        />

                    </div>


                    {{-- NEW PASSWORD --}}
                    <div>

                        <label
                            for="password"
                            class="mb-2 block text-xs font-bold text-slate-700"
                        >
                            Password Baru
                            <span class="text-red-600">*</span>
                        </label>

                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">

                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M7 10V7a5 5 0 0 1 10 0v3m-11 0h12a2 2 0 0 1 2 2v8H4v-8a2 2 0 0 1 2-2Zm5 4v3"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>

                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Masukkan password baru"
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-12 text-sm text-slate-800 placeholder:text-slate-400 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            >

                            <button
                                type="button"
                                data-toggle-password="password"
                                aria-label="Tampilkan password baru"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-blue-600"
                            >
                                <svg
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
                                    <circle cx="12" cy="12" r="3" stroke-width="1.6"/>
                                </svg>
                            </button>

                        </div>

                        <p class="mt-2 flex items-center gap-1.5 text-[11px] text-slate-500">

                            <svg
                                class="h-3.5 w-3.5 text-blue-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="M12 8v4m0 4h.01M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                            Minimal 8 karakter.

                        </p>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-2"
                        />

                    </div>


                    {{-- CONFIRM PASSWORD --}}
                    <div>

                        <label
                            for="password_confirmation"
                            class="mb-2 block text-xs font-bold text-slate-700"
                        >
                            Konfirmasi Password Baru
                            <span class="text-red-600">*</span>
                        </label>

                        <div class="relative">

                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5">

                                <svg
                                    class="h-5 w-5 text-slate-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path
                                        d="M9 12l2 2 4-4m5 2a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"
                                        stroke-width="1.6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>

                            </div>

                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                minlength="8"
                                autocomplete="new-password"
                                placeholder="Ulangi password baru"
                                class="block w-full rounded-xl border border-slate-200 bg-white py-3 pl-11 pr-12 text-sm text-slate-800 placeholder:text-slate-400 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                            >

                            <button
                                type="button"
                                data-toggle-password="password_confirmation"
                                aria-label="Tampilkan konfirmasi password"
                                aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-blue-600"
                            >
                                <svg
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
                                    <circle cx="12" cy="12" r="3" stroke-width="1.6"/>
                                </svg>
                            </button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password_confirmation')"
                            class="mt-2"
                        />

                    </div>


                    {{-- SUBMIT BUTTON --}}
                    <div class="pt-2">

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    d="m5 12 4 4L19 6"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                            Simpan Password Baru

                        </button>

                    </div>

                </form>


                {{-- SECURITY FOOTER --}}
                <div class="border-t border-slate-100 bg-slate-50 px-6 py-4 sm:px-7">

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
                            Jangan membagikan password kepada siapa pun.
                            Gunakan password pribadi untuk menjaga keamanan akun Anda.
                        </p>

                    </div>

                </div>

            </section>


            {{-- ==========================================
                 PAGE FOOTER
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
         PASSWORD VISIBILITY SCRIPT
    =========================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('[data-toggle-password]').forEach(function (button) {

                button.addEventListener('click', function () {

                    const targetId = button.getAttribute('data-toggle-password');
                    const input = document.getElementById(targetId);

                    if (!input) {
                        return;
                    }

                    const showPassword = input.type === 'password';

                    input.type = showPassword ? 'text' : 'password';

                    button.setAttribute(
                        'aria-label',
                        showPassword ? 'Sembunyikan password' : 'Tampilkan password'
                    );

                    button.setAttribute(
                        'aria-pressed',
                        showPassword ? 'true' : 'false'
                    );

                    button.innerHTML = showPassword
                        ? `
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-3.1 3.9M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        `
                        : `
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"
                                    stroke-width="1.6"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                                <circle cx="12" cy="12" r="3" stroke-width="1.6"/>
                            </svg>
                        `;

                });

            });

        });
    </script>

</x-guest-layout>
