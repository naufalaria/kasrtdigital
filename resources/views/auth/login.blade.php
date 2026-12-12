<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Masuk ke Sistem Pencatatan Kas & Iuran Warga Digital RT 10 / RW 03 Ds. Karangdinoyo.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>Masuk Sistem Kas RT — RT 10 / RW 03 Ds. Karangdinoyo</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alegreya:wght@700&family=Recursive:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite('resources/css/login.css')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-12 bg-light-surface">
        <!-- Left Visual Panel (Full-bleed Desktop Image) -->
        <section class="lg:col-span-6 min-w-0 relative min-h-80 lg:min-h-screen bg-light-surface-container-low overflow-hidden flex flex-col justify-between p-gutter-xl xl:p-section">
            <img
                src="{{ asset('images/screen.jpeg') }}"
                alt="Ilustrasi Pendopo Warga RT 10 RW 03 Desa Karangdinoyo yang asri dan harmonis"
                class="absolute inset-0 w-full h-full object-cover object-center"
            >
            <!-- Subtle bottom scrim for high-contrast editorial text -->
            <div class="absolute inset-0 bg-gradient-to-t from-light-on-surface/95 via-light-on-surface/50 to-transparent" aria-hidden="true"></div>

            <!-- Top Brand Mark on Left Panel -->
            <div class="relative z-10 inline-flex self-start items-center gap-gutter-md px-gutter-md py-gutter-sm rounded-lg bg-light-surface-container-lowest border border-light-outline-variant/60 shadow-sm">
                <div class="w-9 h-9 rounded-md bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-label-lg">
                    <span>RT</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-title text-title-md text-light-on-surface leading-tight">KasRT Digital</span>
                    <span class="font-label text-label-md text-light-on-surface-variant">RT 10 / RW 03 Ds. Karangdinoyo</span>
                </div>
            </div>

            <!-- Bottom Editorial Caption -->
            <div class="relative z-10 flex flex-col gap-gutter-sm text-light-on-primary max-w-lg pt-section">
                <div class="inline-flex items-center gap-gutter-xs self-start px-gutter-md py-gutter-xs rounded-full bg-light-primary text-light-on-primary">
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">eco</span>
                    <span class="font-label text-label-md">Karangdinoyo Guyub Rukun</span>
                </div>
                <h2 class="font-headline text-headline-lg text-light-on-primary text-balance">
                    Transparan &amp; Akuntabel untuk Warga
                </h2>
                <p class="font-body text-body-lg text-light-inverse-on-surface text-pretty max-w-prose">
                    Pantau catatan kas, iuran bulanan, dan laporan keuangan RT 10 / RW 03 Ds. Karangdinoyo secara terbuka dan real-time.
                </p>
            </div>
        </section>

        <!-- Right Form Panel -->
        <div class="lg:col-span-6 min-w-0 flex flex-col justify-between bg-light-surface-container-lowest p-gutter-xl xl:p-section">
            <!-- Top Status Pill -->
            <header class="w-full max-w-md mx-auto flex items-center justify-end">
                <div class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-low border border-light-outline-variant/60 text-light-on-surface-variant">
                    <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">verified_user</span>
                    <span class="font-label text-label-md">Portal Warga Resmi</span>
                </div>
            </header>

            <!-- Centered Login Form -->
            <main class="w-full max-w-md mx-auto py-gutter-xl flex flex-col gap-gutter-lg">
                <!-- Card Header -->
                <div class="flex flex-col gap-gutter-sm">
                    <div class="w-12 h-12 rounded-lg bg-light-secondary-container text-light-primary flex items-center justify-center font-label text-title-md">
                        <span>RT</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-light-on-surface text-balance">Masuk ke Sistem</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">Sistem Pencatatan Kas &amp; Iuran Warga Digital</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="px-gutter-md py-gutter-sm rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-start gap-gutter-sm" role="status">
                        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <div class="font-body text-body-md">{!! session('success') !!}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="px-gutter-md py-gutter-sm rounded-md bg-light-error-container text-light-on-error-container flex items-start gap-gutter-sm" role="alert">
                        <span class="material-symbols-outlined text-title-md text-light-error shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <div class="font-body text-body-md">{!! session('error') !!}</div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="px-gutter-md py-gutter-sm rounded-md bg-light-surface-container-high text-light-on-surface flex items-start gap-gutter-sm" role="status">
                        <span class="material-symbols-outlined text-title-md text-light-primary shrink-0 mt-0.5" aria-hidden="true">info</span>
                        <div class="font-body text-body-md">{!! session('warning') !!}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="px-gutter-md py-gutter-sm rounded-md bg-light-error-container text-light-on-error-container flex items-start gap-gutter-sm" role="alert">
                        <span class="material-symbols-outlined text-title-md text-light-error shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <div class="font-body text-body-md">
                            @if($errors->count() === 1)
                                <p>{{ $errors->first() }}</p>
                            @else
                                <ul class="list-disc pl-4 space-y-0.5">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form id="login-form" action="{{ route('login') }}" method="POST" class="flex flex-col gap-gutter-md">
                    @csrf

                    <!-- Nomor HP -->
                    <label for="phone-input" class="flex flex-col gap-gutter-xs w-full">
                        <span class="font-label text-label-lg text-light-on-surface">Nomor HP</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined absolute left-gutter-md text-light-on-surface-variant text-title-md pointer-events-none">call</span>
                            <input
                                id="phone-input"
                                name="no_hp"
                                type="tel"
                                inputmode="numeric"
                                autocomplete="tel"
                                value="{{ old('no_hp') }}"
                                placeholder="081234567890"
                                aria-describedby="phone-hint"
                                required
                                autofocus
                                class="w-full min-w-0 pl-11 pr-gutter-md py-gutter-md rounded-md bg-light-surface-container-low border {{ $errors->has('no_hp') ? 'border-light-error' : 'border-light-outline-variant' }} text-light-on-surface font-mono text-mono-md placeholder:text-light-on-surface-variant focus:bg-light-surface-container-lowest focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change ease-state-change"
                            >
                        </div>
                        <span id="phone-hint" class="font-label text-label-md text-light-on-surface-variant">Gunakan nomor HP yang terdaftar di data warga RT</span>
                    </label>

                    <!-- Password -->
                    <label for="password-input" class="flex flex-col gap-gutter-xs w-full">
                        <span class="font-label text-label-lg text-light-on-surface">Password</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true" class="material-symbols-outlined absolute left-gutter-md text-light-on-surface-variant text-title-md pointer-events-none">lock</span>
                            <input
                                id="password-input"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                required
                                class="w-full min-w-0 pl-11 pr-12 py-gutter-md rounded-md bg-light-surface-container-low border {{ $errors->has('password') ? 'border-light-error' : 'border-light-outline-variant' }} text-light-on-surface font-body text-body-lg placeholder:text-light-on-surface-variant focus:bg-light-surface-container-lowest focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change ease-state-change"
                            >
                            <button
                                id="toggle-password"
                                type="button"
                                aria-label="Tampilkan password"
                                class="inline-flex items-center justify-center p-gutter-sm rounded-full text-light-on-surface-variant hover:bg-light-surface-container-high hover:text-light-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change absolute right-gutter-xs cursor-pointer"
                            >
                                <span id="toggle-password-icon" class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                    </label>

                    <!-- Ingat saya -->
                    <div class="flex items-center justify-between pt-gutter-xs">
                        <label class="inline-flex items-center gap-gutter-sm cursor-pointer select-none">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="login-checkbox w-4 h-4 rounded-sm border border-light-outline text-light-primary focus:ring-light-primary focus:ring-2 focus:ring-offset-1 transition-colors duration-state-change"
                            >
                            <span class="font-body text-body-md text-light-on-surface">Ingat saya</span>
                        </label>
                    </div>

                    <!-- Submit Feedback (Hidden by default) -->
                    <div id="login-feedback" hidden role="status" aria-live="polite" class="px-gutter-md py-gutter-sm rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">check_circle</span>
                        <span class="font-body text-body-md">Memverifikasi akun warga RT 10 / RW 03...</span>
                    </div>

                    <!-- Primary Action Button -->
                    <div class="pt-gutter-sm">
                        <button
                            id="login-submit"
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary focus-visible:ring-offset-2 active:scale-95 transition-colors duration-state-change ease-state-change cursor-pointer"
                        >
                            <span>Masuk</span>
                        </button>
                    </div>
                </form>
            </main>

            <!-- Footer -->
            <footer class="w-full max-w-md mx-auto pt-gutter-md">
                <p class="font-label text-label-md text-light-on-surface-variant">
                    Kas dan iuran RT digital yang transparan dan akuntabel untuk RT 10 / RW 03 Ds. Karangdinoyo.
                </p>
            </footer>
        </div>
    </div>

    <script>
        (function () {
            var toggleBtn = document.getElementById('toggle-password');
            var passwordInput = document.getElementById('password-input');
            var toggleIcon = document.getElementById('toggle-password-icon');
            var loginForm = document.getElementById('login-form');
            var feedback = document.getElementById('login-feedback');
            var submitBtn = document.getElementById('login-submit');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    var isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.textContent = isPassword ? 'visibility_off' : 'visibility';
                    toggleBtn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            if (loginForm && feedback) {
                loginForm.addEventListener('submit', function () {
                    if (loginForm.checkValidity()) {
                        feedback.removeAttribute('hidden');
                        if (submitBtn) {
                            submitBtn.setAttribute('aria-busy', 'true');
                        }
                    }
                });
            }
        })();
    </script>

</body>
</html>
