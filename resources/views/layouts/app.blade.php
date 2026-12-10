<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem pengelolaan iuran, pembayaran, dan kas RT.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ $title ?? 'KasRT Digital' }} - {{ \App\Models\Pengaturan::ambil()->nama_rt }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600;700&family=Schibsted+Grotesk:wght@700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col antialiased">
    @php
        $user = auth()->user();
        $pengaturan = \App\Models\Pengaturan::ambil();
    @endphp

    <header class="app-header">
        <div class="app-header__top">
            <a href="{{ route('dashboard') }}" class="brand" aria-label="KasRT Digital, dashboard">
                <span class="brand__mark" aria-hidden="true">RT</span>
                <span>
                    <span class="brand__name">KasRT Digital</span>
                    <span class="brand__place">{{ $pengaturan->nama_rt }}</span>
                </span>
            </a>

            @if($user)
                <div class="account">
                    <div class="account__identity">
                        <span class="account__name">{{ $user->name }}</span>
                        <span class="account__role">
                            @if($user->isWarga())
                                Warga
                            @elseif($user->isBendahara())
                                Bendahara
                            @else
                                Ketua RT
                            @endif
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="nav-action" title="Keluar">Keluar</button>
                    </form>
                </div>
            @endif
        </div>

        @if($user)
            <nav class="app-nav" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="app-nav__link" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>

                @if($user->isWarga())
                    <a href="{{ route('tagihan.saya') }}" class="app-nav__link" @if(request()->routeIs('tagihan.saya')) aria-current="page" @endif>Tagihan saya</a>
                @endif

                @if($user->isBendahara())
                    <a href="{{ route('warga.index') }}" class="app-nav__link" @if(request()->routeIs('warga.*')) aria-current="page" @endif>Data warga</a>
                    <a href="{{ route('tagihan.index') }}" class="app-nav__link" @if(request()->routeIs('tagihan.*') && !request()->routeIs('tagihan.saya')) aria-current="page" @endif>Tagihan</a>
                    <a href="{{ route('pembayaran.antrean') }}" class="app-nav__link" @if(request()->routeIs('pembayaran.*')) aria-current="page" @endif>
                        Pembayaran
                        @php
                            $pendingCount = \App\Models\Pembayaran::where('status', 'menunggu')->count();
                        @endphp
                        @if($pendingCount > 0)
                            <span class="nav-count">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('pengeluaran.index') }}" class="app-nav__link" @if(request()->routeIs('pengeluaran.*')) aria-current="page" @endif>Pengeluaran</a>
                    <a href="{{ route('donasi.index') }}" class="app-nav__link" @if(request()->routeIs('donasi.*')) aria-current="page" @endif>Donasi</a>
                @endif

                @if($user->isKetua())
                    <a href="{{ route('tagihan.index') }}" class="app-nav__link" @if(request()->routeIs('tagihan.*')) aria-current="page" @endif>Daftar tagihan</a>
                    <a href="{{ route('pengeluaran.index') }}" class="app-nav__link" @if(request()->routeIs('pengeluaran.*')) aria-current="page" @endif>
                        Persetujuan pengeluaran
                        @php
                            $pendingApproval = \App\Models\Pengeluaran::where('status', 'menunggu')->count();
                        @endphp
                        @if($pendingApproval > 0)
                            <span class="nav-count">{{ $pendingApproval }}</span>
                        @endif
                    </a>
                @endif

                <a href="{{ route('laporan.bulanan') }}" class="app-nav__link" @if(request()->routeIs('laporan.*')) aria-current="page" @endif>Laporan kas</a>

                @if($user->isBendahara() || $user->isKetua())
                    <a href="{{ route('pengaturan.index') }}" class="app-nav__link" @if(request()->routeIs('pengaturan.*')) aria-current="page" @endif>Pengaturan</a>
                    <a href="{{ route('activity-log.index') }}" class="app-nav__link" @if(request()->routeIs('activity-log.*')) aria-current="page" @endif>Audit log</a>
                @endif
            </nav>
        @endif
    </header>

    <main class="app-main flex-1">
        @if(session('success'))
            <div class="app-alert mb-5 flex items-start gap-3 border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status">
                <span class="font-semibold">Berhasil:</span>
                <div>{!! session('success') !!}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="app-alert mb-5 flex items-start gap-3 border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <span class="font-semibold">Perhatian:</span>
                <div>{!! session('error') !!}</div>
            </div>
        @endif

        @if(session('warning'))
            <div class="app-alert mb-5 flex items-start gap-3 border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800" role="status">
                <span class="font-semibold">Info:</span>
                <div>{!! session('warning') !!}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="app-alert mb-5 border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800" role="alert">
                <p class="mb-1 font-semibold">Terdapat kesalahan:</p>
                <ul class="list-disc space-y-0.5 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="app-footer mt-auto">
        <div class="app-footer__inner">
            Kas dan iuran RT digital yang transparan dan akuntabel untuk {{ $pengaturan->nama_rt }}.
        </div>
    </footer>
</body>
</html>
