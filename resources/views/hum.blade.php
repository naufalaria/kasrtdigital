<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Hum mencatat tagihan, pembayaran, dan laporan kas RT untuk warga dan pengurus.">
    <title>Hum — Kas RT Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@500;600&family=IBM+Plex+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,400;6..72,500&display=swap" rel="stylesheet">
    @vite('resources/css/hum.css')
</head>
<body>
    <div class="hum-page">
        <header class="hum-header">
            <a class="hum-brand" href="{{ route('home') }}" aria-label="Hum, beranda">Hum<span>Kas RT Digital</span></a>
            <nav class="hum-nav" aria-label="Navigasi utama">
                <a class="hum-nav__link" href="#cara-kerja">Cara kerja</a>
                <a class="hum-button hum-button--primary" href="{{ route('login') }}">Masuk</a>
            </nav>
        </header>

        <main id="main">
            <section class="hum-hero hum-container" aria-labelledby="hero-title">
                <div class="hum-hero__copy">
                    <h1 id="hero-title">Kas RT, tercatat jelas.</h1>
                    <p class="hum-lead">Tagihan, pembayaran, dan laporan kas dapat ditinjau warga melalui aplikasi.</p>
                    <a class="hum-button hum-button--outline" href="{{ route('login') }}">Masuk ke akun</a>
                </div>

                <figure class="hum-hero__proof">
                    <div class="hum-screen" data-slot="hero" data-alt="Tampilan contoh dashboard warga dengan ringkasan kas dan tagihan">
                        <div class="hum-screen__heading">
                            <h2>Dashboard warga</h2>
                            <span>Contoh tampilan</span>
                        </div>
                        <section class="hum-screen__section" aria-labelledby="sample-cash-title">
                            <div class="hum-screen__section-head">
                                <h3 id="sample-cash-title">Uang kas RT bulan ini</h3>
                                <span>Bulan ini</span>
                            </div>
                            <dl class="hum-screen__summary">
                                <div><dt>Saldo kas saat ini</dt><dd>—</dd></div>
                                <div><dt>Uang masuk</dt><dd>—</dd></div>
                                <div><dt>Uang keluar</dt><dd>—</dd></div>
                            </dl>
                        </section>
                        <section class="hum-screen__section" aria-labelledby="sample-dues-title">
                            <div class="hum-screen__section-head">
                                <h3 id="sample-dues-title">Tagihan iuran keluarga</h3>
                                <span>Tagihan</span>
                            </div>
                            <p class="hum-screen__empty">Belum ada data tagihan yang tercatat untuk akun ini.</p>
                        </section>
                    </div>
                    <figcaption>Contoh antarmuka tanpa data warga atau nilai transaksi.</figcaption>
                </figure>
            </section>

            <section class="hum-split hum-container" id="cara-kerja" aria-labelledby="roles-title">
                <div class="hum-split__copy">
                    <h2 id="roles-title">Catatan berbeda untuk tiap peran.</h2>
                    <p>Warga meninjau tagihan dan laporan. Bendahara mengelola pencatatan. Ketua meninjau pengeluaran.</p>
                </div>
                <div class="hum-proof-list" aria-label="Peran pengguna">
                    <div><h3>Warga</h3><p>Tagihan sendiri, riwayat pembayaran, dan laporan kas.</p></div>
                    <div><h3>Bendahara</h3><p>Data warga, tagihan, dan pemeriksaan pembayaran.</p></div>
                    <div><h3>Ketua RT</h3><p>Laporan kas dan keputusan atas pengeluaran.</p></div>
                </div>
            </section>

            <section class="hum-split hum-split--report hum-container" aria-labelledby="report-title">
                <div class="hum-split__copy">
                    <h2 id="report-title">Saldo mengikuti catatan.</h2>
                    <p>Laporan merangkum uang masuk, uang keluar, dan saldo akhir per bulan.</p>
                    <a class="hum-text-link" href="{{ route('login') }}">Lihat laporan setelah masuk</a>
                </div>
                <figure class="hum-split__proof">
                    <div class="hum-screen hum-screen--sheet" data-slot="report" data-alt="Contoh tabel laporan kas bulanan">
                        <div class="hum-screen__heading">
                            <h3>Laporan kas bulanan</h3>
                            <span>Ringkasan</span>
                        </div>
                        <dl class="hum-screen__ledger">
                            <div><dt>Pemasukan</dt><dd>Tagihan dan donasi</dd></div>
                            <div><dt>Pengeluaran</dt><dd>Transaksi disetujui</dd></div>
                            <div><dt>Saldo akhir</dt><dd>Dihitung dari transaksi</dd></div>
                        </dl>
                    </div>
                    <figcaption>Susunan mengikuti laporan kas yang tersedia di aplikasi.</figcaption>
                </figure>
            </section>

            <section class="hum-split hum-container" aria-labelledby="payment-title">
                <div class="hum-split__copy">
                    <h2 id="payment-title">Pembayaran tetap di luar aplikasi.</h2>
                    <p>Warga membayar langsung. Hum mencatat pembayaran setelah bendahara memeriksanya.</p>
                </div>
                <div class="hum-screen hum-screen--sheet" data-slot="payment" data-alt="Contoh status pemeriksaan bukti pembayaran">
                    <div class="hum-screen__heading">
                        <h3>Pemeriksaan pembayaran</h3>
                        <span>Contoh alur</span>
                    </div>
                    <dl class="hum-screen__ledger">
                        <div><dt>Transfer</dt><dd>Bukti menunggu pemeriksaan</dd></div>
                        <div><dt>Tunai</dt><dd>Dicatat bendahara</dd></div>
                        <div><dt>Konfirmasi</dt><dd>Memperbarui status tagihan</dd></div>
                    </dl>
                </div>
            </section>

            <section class="hum-split hum-split--close hum-container" aria-labelledby="approval-title">
                <div class="hum-split__copy">
                    <h2 id="approval-title">Pengeluaran perlu persetujuan.</h2>
                    <p>Bendahara mengajukan pengeluaran. Ketua memberi keputusan sebelum transaksi memengaruhi saldo.</p>
                    <a class="hum-button hum-button--outline" href="{{ route('login') }}">Masuk ke akun</a>
                </div>
                <div class="hum-screen hum-screen--ink" data-slot="approval" data-alt="Contoh antrean persetujuan pengeluaran oleh Ketua RT">
                    <div class="hum-screen__heading">
                        <h3>Persetujuan pengeluaran</h3>
                        <span>Contoh alur</span>
                    </div>
                    <dl class="hum-screen__ledger">
                        <div><dt>Status</dt><dd>Menunggu keputusan Ketua</dd></div>
                        <div><dt>Saldo</dt><dd>Berubah setelah disetujui</dd></div>
                    </dl>
                </div>
            </section>
        </main>

        <footer class="hum-footer hum-container">
            <a class="hum-brand" href="{{ route('home') }}" aria-label="Hum, kembali ke beranda">Hum</a>
            <p>Catatan kas untuk warga dan pengurus RT.</p>
            <a class="hum-text-link" href="{{ route('login') }}">Masuk</a>
        </footer>
    </div>
    <script>
        window.hallmarkSlots = (slots) => {
            for (const [key, value] of Object.entries(slots)) {
                const slot = document.querySelector(`[data-slot="${key}"]`);
                if (!slot) {
                    continue;
                }
                const image = new Image();
                image.src = typeof value === 'string' ? value : value.src;
                image.alt = (typeof value === 'object' && value.alt) || slot.dataset.alt || '';
                slot.querySelectorAll(':scope > img').forEach((existingImage) => existingImage.remove());
                slot.prepend(image);
            }
        };
        document.querySelectorAll('[data-slot] img').forEach((image) => {
            if (image.complete && !image.naturalWidth) {
                image.remove();
            } else {
                image.addEventListener('error', () => image.remove(), { once: true });
            }
        });
    </script>
</body>
</html>
