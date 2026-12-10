# PRD: Sistem Kas dan Iuran RT

Versi 1.0 | 19 November 2026 | Status: Draft | Framework: Laravel 13

## 1. Ringkasan Produk

Aplikasi web untuk mencatat dan mengelola uang kas RT (iuran warga dan pengeluaran) secara digital, transparan, dan mudah diaudit. Aplikasi hanya mencatat dan mengelola kas, tidak memproses pembayaran: warga membayar di luar aplikasi (tunai atau transfer ke rekening bendahara), lalu bendahara memeriksa bukti transfer yang diunggah warga dan mengonfirmasinya, atau langsung mencatat pembayaran tunai. Bendahara mencatat transaksi, Ketua menyetujui pengeluaran, dan warga dapat melihat tagihan serta laporan kas kapan saja lewat HP.

Proyek ini juga dirancang sebagai studi kasus penerapan konsep OOP (encapsulation, inheritance, polymorphism, abstraction, interface) dan design pattern (State, Strategy, Observer, Template Method).

## 2. Latar Belakang dan Masalah

- Pencatatan kas RT masih manual (buku tulis), rawan salah hitung dan hilang.
- Warga sulit mengetahui status iuran dan ke mana uang kas digunakan.
- Penagihan iuran dilakukan manual sehingga sering terlambat atau terlewat.
- Pembuatan laporan bulanan memakan waktu dan sulit diverifikasi.
- Pengeluaran sering tidak melalui persetujuan yang tercatat.

## 3. Tujuan dan Metrik Keberhasilan

| Tujuan | Metrik | Target |
|---|---|---|
| Pencatatan akurat | Selisih saldo sistem vs saldo fisik | 0 selisih |
| Transparansi | Warga yang membuka laporan kas | minimal 60% per bulan |
| Efisiensi | Waktu pembuatan laporan bulanan | kurang dari 1 menit |
| Ketepatan bayar | Tagihan lunas sebelum jatuh tempo | naik minimal 20% |
| Akuntabilitas | Pengeluaran dengan persetujuan Ketua | 100% |

## 4. Ruang Lingkup

### Dalam lingkup (MVP)

- Autentikasi dan peran pengguna
- Manajemen data warga (KK)
- Tagihan iuran bulanan otomatis
- Pembayaran tunai dicatat bendahara; pembayaran transfer lewat unggah bukti oleh warga dan konfirmasi bendahara (uang tetap berpindah di luar aplikasi)
- Pencatatan pengeluaran dengan persetujuan Ketua
- Perhitungan saldo kas
- Laporan kas bulanan dan daftar penunggak
- Pengingat tagihan menunggak

### Di luar lingkup (versi awal)

- Pembayaran online di dalam aplikasi (payment gateway, QRIS, virtual account): aplikasi hanya mencatat
- Aplikasi mobile native; login atau reset password via OTP (reset dilakukan bendahara)
- Multi-RT dalam satu instalasi (disiapkan, belum dibangun)
- Akuntansi lengkap (jurnal, neraca)

## 5. Pengguna dan Peran

| Peran | Deskripsi | Hak akses utama |
|---|---|---|
| **Warga** | Kepala keluarga anggota RT (akun login opsional, dibuat bendahara) | Lihat tagihan sendiri, unggah bukti transfer, lihat riwayat bayar dan laporan kas |
| **Bendahara** | Pengelola kas harian | Kelola warga, buat tagihan, periksa dan konfirmasi bukti transfer, catat pembayaran tunai, ajukan pengeluaran |
| **Ketua** | Ketua RT | Setujui atau tolak pengeluaran, lihat semua laporan |

Catatan: Bendahara tidak boleh menyetujui pengeluaran yang ia ajukan sendiri.

## 6. User Stories

**Warga**

- Sebagai warga, saya ingin melihat tagihan iuran saya agar tahu berapa yang harus dibayar.
- Sebagai warga, saya ingin melihat laporan kas agar yakin uang dikelola dengan benar.
- Sebagai warga, saya ingin mengunggah bukti transfer dan melihat statusnya (menunggu, dikonfirmasi, ditolak), serta menerima pengingat jika iuran belum lunas.

**Bendahara**

- Sebagai bendahara, saya ingin tagihan bulanan dibuat otomatis agar tidak input satu per satu.
- Sebagai bendahara, saya ingin memeriksa bukti transfer warga lalu mengonfirmasinya, dan mencatat pembayaran tunai dengan cepat.
- Sebagai bendahara, saya ingin mengajukan pengeluaran beserta foto nota.
- Sebagai bendahara, saya ingin laporan bulanan tercetak otomatis.

**Ketua**

- Sebagai ketua, saya ingin menyetujui atau menolak pengeluaran agar kas terkontrol.
- Sebagai ketua, saya ingin melihat ringkasan saldo dan daftar penunggak.

## 7. Kebutuhan Fungsional

Prioritas: **P0** = wajib MVP, **P1** = penting, **P2** = nice to have.

### 7.1 Autentikasi dan Akun

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-01 | Login dengan no. HP dan password | P0 |
| FR-02 | Pembatasan akses berdasarkan peran (warga, bendahara, ketua) | P0 |
| FR-03 | Bendahara membuat akun warga (opsional, no. HP sebagai username, password acak sementara), mereset password, dan menonaktifkan akun; tidak ada pendaftaran mandiri | P0 |
| FR-04 | Warga wajib mengganti password sementara saat login pertama, dan dapat mengubah password kapan saja | P0 |

### 7.2 Data Warga

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-10 | CRUD data warga (nama KK, alamat, no. HP, jumlah anggota); warga tanpa akun tetap terdaftar dan ditagih | P0 |
| FR-11 | Status warga aktif atau tidak aktif (pindah) | P1 |
| FR-12 | Pencarian dan filter warga | P1 |

### 7.3 Tagihan Iuran

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-20 | Pengaturan nominal iuran dan tanggal jatuh tempo | P0 |
| FR-21 | Pembuatan tagihan bulanan otomatis untuk semua warga aktif (scheduler) | P0 |
| FR-22 | Status tagihan: Belum Bayar, Dibayar Sebagian, Lunas, Menunggak | P0 |
| FR-23 | Pembebasan atau keringanan iuran per warga dengan alasan | P2 |

### 7.4 Pembayaran

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-30 | Bendahara mencatat langsung pembayaran tunai atau penagihan keliling (otomatis berstatus Dikonfirmasi), termasuk transfer atas nama warga tanpa akun dari bukti yang dikirim lewat chat; aplikasi tidak memproses uang | P0 |
| FR-31 | Pembayaran sebagian (cicilan) | P0 |
| FR-32 | Warga mengunggah bukti transfer (foto) untuk tagihannya; pembayaran berstatus Menunggu Konfirmasi | P0 |
| FR-33 | Bendahara memeriksa bukti transfer lalu mengonfirmasi atau menolak (dengan alasan); hanya pembayaran terkonfirmasi yang memengaruhi tagihan dan saldo. Pembayaran ditolak jika tagihan sudah lunas | P0 |
| FR-34 | Kuitansi pembayaran (PDF) | P2 |

### 7.5 Transaksi dan Kas

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-40 | Jenis transaksi: Iuran, Donasi, Pengeluaran | P0 |
| FR-41 | Pengeluaran dibuat bendahara dengan status Menunggu Persetujuan | P0 |
| FR-42 | Ketua dapat menyetujui atau menolak pengeluaran, dengan catatan | P0 |
| FR-43 | Saldo dihitung dari transaksi yang disetujui | P0 |
| FR-44 | Pengeluaran ditolak sistem jika melebihi saldo | P0 |
| FR-45 | Unggah foto nota pengeluaran | P1 |
| FR-46 | Pencatatan donasi atau pemasukan lain | P1 |

### 7.6 Laporan

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-50 | Laporan kas bulanan (pemasukan, pengeluaran, saldo akhir) | P0 |
| FR-51 | Daftar warga menunggak | P0 |
| FR-52 | Laporan tahunan | P1 |
| FR-53 | Export PDF | P1 |
| FR-54 | Export Excel | P2 |
| FR-55 | Grafik pemasukan vs pengeluaran per bulan | P2 |

### 7.7 Notifikasi

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-60 | Status tagihan otomatis menjadi Menunggak setelah jatuh tempo | P0 |
| FR-61 | Pengingat WhatsApp ke warga yang menunggak | P1 |
| FR-62 | Notifikasi ke Ketua saat ada pengeluaran baru | P2 |

### 7.8 Audit

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-70 | Log aktivitas (siapa, apa, kapan) untuk transaksi dan perubahan status | P1 |

## 8. Aturan Bisnis

1. Satu warga memiliki satu tagihan per periode (bulan). Akun login bersifat opsional dan hanya dibuat bendahara; akun Bendahara dan Ketua dibuat lewat seeder saat instalasi.
2. Saldo tidak disimpan sebagai angka yang bisa diedit, tetapi dihitung dari transaksi berstatus disetujui.
3. Pengeluaran baru berstatus Menunggu Persetujuan dan tidak memengaruhi saldo sampai disetujui.
4. Pembuat pengeluaran tidak boleh menjadi penyetuju pengeluaran yang sama.
5. Transaksi yang sudah disetujui tidak dapat dihapus, hanya dapat dikoreksi dengan transaksi pembalik.
6. Tagihan menjadi Menunggak jika melewati jatuh tempo dan belum Lunas.
7. Tagihan Lunas tidak menerima pembayaran tambahan.
8. Jumlah pembayaran harus lebih dari nol dan tidak melebihi sisa tagihan. Aplikasi tidak memproses uang. Pembayaran transfer baru memengaruhi tagihan dan saldo setelah bukti dikonfirmasi bendahara.

## 9. Kebutuhan Non-Fungsional

| Aspek | Kebutuhan |
|---|---|
| Kegunaan | Tampilan responsif, mobile-first, bahasa Indonesia sederhana |
| Performa | Halaman utama dimuat kurang dari 3 detik pada koneksi 4G |
| Keamanan | Password ter-hash, proteksi CSRF, validasi input, otorisasi lewat Policy |
| Integritas data | Operasi kas memakai database transaction |
| Ketersediaan | Backup database harian |
| Maintainability | Logika bisnis dipisah ke Service class, cakupan test pada alur kritis |
| Privasi | Warga hanya melihat tagihan sendiri, laporan kas bersifat ringkasan tanpa data pribadi warga lain |

## 10. Arsitektur dan Penerapan OOP

### 10.1 Stack Teknologi

- Laravel 13 dengan PHP 8.3 atau lebih baru, MySQL
- Blade dan Tailwind CSS (Laravel Breeze)
- Laravel Scheduler dan Queue untuk tagihan otomatis dan notifikasi
- barryvdh/laravel-dompdf untuk PDF, maatwebsite/excel untuk Excel (opsional)
- Pest atau PHPUnit untuk testing

### 10.2 Pemetaan Konsep OOP

| Konsep | Penerapan |
|---|---|
| Inheritance dan Abstraction | `Transaksi` (abstract) diturunkan ke `Iuran`, `Donasi`, `Pengeluaran` |
| Polymorphism | `pengaruhKeSaldo()` bernilai positif untuk iuran dan donasi, negatif untuk pengeluaran |
| Encapsulation | `KasService` sebagai satu-satunya jalur mengubah kas, lengkap dengan validasi saldo |
| Interface dan Strategy | Aturan pencatatan per metode bayar (misalnya transfer wajib bukti, tunai tidak) lewat `MetodeBayarInterface`, atau cukup Enum metode; alur Menunggu Konfirmasi, Dikonfirmasi, Ditolak dapat memakai State seperti pada tagihan |
| State | `TagihanState`: `BelumBayar`, `DibayarSebagian`, `Lunas`, `Menunggak` |
| Observer | Event `TagihanMenunggak` dengan Listener `KirimPengingatWhatsApp` |
| Template Method | `LaporanKas` (abstract) dengan `LaporanBulanan` dan `LaporanTahunan` |
| Hak akses | `PengeluaranPolicy`: hanya Ketua yang dapat menyetujui |

### 10.3 Struktur Folder Utama

```
app/
├── Models/        User, Warga, Tagihan, Transaksi, Iuran, Donasi, Pengeluaran
├── Services/      KasService, Pembayaran/*, Laporan/*
├── States/        TagihanState, BelumBayar, DibayarSebagian, Lunas, Menunggak
├── Events/        TagihanMenunggak
├── Listeners/     KirimPengingatWhatsApp
├── Policies/      PengeluaranPolicy
└── Http/          Controllers, Requests
```

## 11. Model Data

| Tabel | Kolom utama |
|---|---|
| `users` | id, name, no_hp, password, role, aktif, wajib_ganti_password |
| `warga` | id, user_id (boleh kosong), nama_kk, no_hp, alamat, jumlah_anggota, aktif |
| `tagihan` | id, warga_id, periode, jumlah, terbayar, status, jatuh_tempo |
| `pembayaran` | id, tagihan_id, jumlah, metode, bukti, status (menunggu/dikonfirmasi/ditolak), diajukan_oleh (kosong jika dicatat langsung bendahara), dikonfirmasi_oleh, catatan_penolakan, tanggal |
| `transaksi` | id, jenis, jumlah, tanggal, keterangan, bukti, status, dibuat_oleh, disetujui_oleh |
| `pengaturan` | id, nominal_iuran, tanggal_jatuh_tempo, nama_rt |
| `activity_log` | id, user_id, aksi, objek, waktu |

Relasi utama: User 0..1 ke 1 Warga (akun opsional), Warga 1-N Tagihan, Tagihan 1-N Pembayaran, Pembayaran yang dikonfirmasi menghasilkan 1 Transaksi bertipe Iuran.

## 12. Alur Utama

**Alur 1: Tagihan dan pembayaran**

1. Scheduler membuat tagihan bulanan untuk semua warga aktif (status Belum Bayar).
2. Warga membayar di luar aplikasi: tunai ke bendahara (dicatat langsung) atau transfer ke rekening bendahara lalu mengunggah bukti di aplikasi.
3. Bendahara memeriksa bukti lalu mengonfirmasi atau menolak. Jika dikonfirmasi, sistem membuat transaksi Iuran dan memperbarui status tagihan (Dibayar Sebagian atau Lunas).
4. Saldo kas bertambah.

**Alur 2: Pengeluaran**

1. Bendahara mengajukan pengeluaran beserta nota.
2. Status Menunggu Persetujuan.
3. Ketua menyetujui atau menolak.
4. Jika disetujui dan saldo mencukupi, saldo berkurang. Jika saldo kurang, sistem menolak.

**Alur 3: Menunggak**

1. Scheduler harian memeriksa tagihan yang lewat jatuh tempo.
2. Status berubah menjadi Menunggak dan event dipicu.
3. Listener mengirim pengingat WhatsApp ke warga.

**Alur 4: Laporan**

1. Ketua atau bendahara memilih periode.
2. Sistem menghitung total pemasukan, pengeluaran, saldo akhir, dan daftar penunggak.
3. Laporan ditampilkan dan dapat diunduh sebagai PDF.

## 13. Daftar Halaman

| Peran | Halaman |
|---|---|
| Semua | Login, ubah password |
| Warga | Dashboard tagihan saya, form unggah bukti transfer, riwayat pembayaran, laporan kas ringkas |
| Bendahara | Dashboard kas, data warga dan akun, daftar tagihan, antrean konfirmasi bukti transfer, form pencatatan pembayaran tunai, form pengeluaran, laporan |
| Ketua | Dashboard ringkasan, antrean persetujuan pengeluaran, laporan, daftar penunggak |

## 14. Kriteria Penerimaan (Acceptance Criteria)

| Skenario | Hasil yang diharapkan |
|---|---|
| Bendahara mengonfirmasi bukti transfer Rp 20.000 untuk tagihan Rp 20.000 | Status tagihan Lunas, saldo bertambah Rp 20.000 |
| Bendahara mengonfirmasi bukti transfer Rp 10.000 dari tagihan Rp 20.000 | Status Dibayar Sebagian, sisa Rp 10.000 |
| Pembayaran pada tagihan Lunas | Ditolak dengan pesan kesalahan |
| Pengeluaran melebihi saldo | Ditolak: "Saldo kas tidak cukup" |
| Bendahara mencoba menyetujui pengeluaran | Ditolak oleh Policy (403) |
| Tagihan lewat jatuh tempo belum lunas | Status Menunggak, pengingat terkirim |
| Warga membuka data tagihan warga lain | Ditolak (403) |
| Laporan bulanan dibuka | Total pemasukan dikurangi pengeluaran sama dengan saldo akhir |

## 15. Rencana Rilis

| Fase | Cakupan | Estimasi |
|---|---|---|
| 1. Fondasi | Setup Laravel, autentikasi, peran, migration, data warga | Minggu 1 |
| 2. Inti kas | Model Transaksi, KasService, tagihan dan State, pencatatan pembayaran | Minggu 2 sampai 3 |
| 3. Persetujuan | Pengeluaran, Policy, validasi saldo | Minggu 4 |
| 4. Laporan dan notifikasi | Laporan bulanan, PDF, scheduler, event pengingat | Minggu 5 |
| 5. Pengujian dan rilis | Test skenario kritis, perbaikan UI, deploy | Minggu 6 |

Estimasi dapat disesuaikan dengan waktu dan ukuran tim.

## 16. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Warga kurang familiar dengan teknologi | Adopsi rendah | Tampilan sederhana, bendahara tetap menjadi pengisi data utama |
| Kesalahan input nominal | Saldo salah | Konfirmasi sebelum simpan, transaksi pembalik untuk koreksi, audit log |
| Biaya atau gangguan API WhatsApp | Pengingat gagal | Antrian dengan retry, fallback tampilan status di dashboard |
| Kehilangan data | Kas tidak bisa diaudit | Backup harian otomatis |
| Bendahara dan Ketua tidak aktif memakai sistem | Data tidak terbarui | Pelatihan singkat, panduan satu halaman |

## 17. Pertanyaan Terbuka

1. Apakah nominal iuran sama untuk semua warga, atau ada tarif berbeda (misalnya kontrak vs milik sendiri)?
2. Apakah rekening transfer atas nama bendahara atau rekening khusus kas RT, dan bagaimana bukti transfer dicocokkan dengan pencatatan?
3. Siapa yang membuat akun awal Bendahara dan Ketua saat instalasi, dan bagaimana akses dialihkan jika bendahara berganti?
4. Layanan WhatsApp apa yang akan dipakai (Fonnte, Wablas, atau lainnya) dan siapa yang menanggung biayanya?
5. Apakah perlu persetujuan bertingkat untuk pengeluaran bernominal besar?
6. Proyek ini untuk tugas kuliah, portofolio, atau dipakai langsung oleh RT?
