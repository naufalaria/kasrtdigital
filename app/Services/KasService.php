<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Donasi;
use App\Models\Iuran;
use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Tagihan;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class KasService
{
    /** POLIMORFISME: method yang sama menghitung dampak saldo sesuai jenis transaksi konkret. */
    public function hitungSaldo(): int
    {
        return Transaksi::where('status', 'disetujui')
            ->get()
            ->sum(fn (Transaksi $t) => $t->pengaruhKeSaldo());
    }

    public function ajukanPengeluaran(User $bendahara, array $data): Pengeluaran
    {
        return DB::transaction(function () use ($bendahara, $data) {
            $pengeluaran = Pengeluaran::create([
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'] ?? Carbon::today()->toDateString(),
                'keterangan' => $data['keterangan'],
                'bukti' => $data['bukti'] ?? null,
                'status' => 'menunggu',
                'dibuat_oleh' => $bendahara->id,
            ]);

            $this->catatLog($bendahara, 'Pengajuan Pengeluaran', 'Pengeluaran #'.$pengeluaran->id, 'Mengajukan pengeluaran sebesar Rp '.number_format($data['jumlah'], 0, ',', '.').' - '.$data['keterangan']);

            return $pengeluaran;
        });
    }

    public function setujuiPengeluaran(User $ketua, Pengeluaran $pengeluaran, ?string $catatan = null): void
    {
        if ($pengeluaran->dibuat_oleh === $ketua->id) {
            throw new DomainException('Pembuat pengeluaran tidak boleh menyetujui pengeluaran yang diajukan sendiri.');
        }

        if ($pengeluaran->status !== 'menunggu') {
            throw new DomainException('Pengeluaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($ketua, $pengeluaran, $catatan) {
            $saldoSaatIni = $this->hitungSaldo();
            if ($saldoSaatIni < $pengeluaran->jumlah) {
                throw new DomainException('Saldo kas tidak cukup.');
            }

            $pengeluaran->status = 'disetujui';
            $pengeluaran->disetujui_oleh = $ketua->id;
            $pengeluaran->catatan_persetujuan = $catatan;
            $pengeluaran->save();

            $this->catatLog($ketua, 'Menyetujui Pengeluaran', 'Pengeluaran #'.$pengeluaran->id, 'Menyetujui pengeluaran Rp '.number_format($pengeluaran->jumlah, 0, ',', '.').($catatan ? ' (Catatan: '.$catatan.')' : ''));
        });
    }

    public function tolakPengeluaran(User $ketua, Pengeluaran $pengeluaran, string $catatan): void
    {
        if ($pengeluaran->dibuat_oleh === $ketua->id) {
            throw new DomainException('Pembuat pengeluaran tidak boleh menolak pengeluaran yang diajukan sendiri.');
        }

        if ($pengeluaran->status !== 'menunggu') {
            throw new DomainException('Pengeluaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($ketua, $pengeluaran, $catatan) {
            $pengeluaran->status = 'ditolak';
            $pengeluaran->disetujui_oleh = $ketua->id;
            $pengeluaran->catatan_persetujuan = $catatan;
            $pengeluaran->save();

            $this->catatLog($ketua, 'Menolak Pengeluaran', 'Pengeluaran #'.$pengeluaran->id, 'Menolak pengeluaran: '.$catatan);
        });
    }

    public function catatDonasi(User $user, array $data): Donasi
    {
        return DB::transaction(function () use ($user, $data) {
            $donasi = Donasi::create([
                'jumlah' => $data['jumlah'],
                'tanggal' => $data['tanggal'] ?? Carbon::today()->toDateString(),
                'keterangan' => $data['keterangan'],
                'bukti' => $data['bukti'] ?? null,
                'status' => 'disetujui',
                'dibuat_oleh' => $user->id,
                'disetujui_oleh' => $user->id,
            ]);

            $this->catatLog($user, 'Pencatatan Donasi', 'Donasi #'.$donasi->id, 'Mencatat donasi/pemasukan lain sebesar Rp '.number_format($data['jumlah'], 0, ',', '.').' - '.$data['keterangan']);

            return $donasi;
        });
    }

    public function catatPembayaranLangsung(User $bendahara, Tagihan $tagihan, int $jumlah, string $metode, ?string $keterangan = null): Pembayaran
    {
        return DB::transaction(function () use ($bendahara, $tagihan, $jumlah, $metode, $keterangan) {
            $tagihan->bayar($jumlah);

            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'jumlah' => $jumlah,
                'metode' => $metode,
                'bukti' => null,
                'status' => 'dikonfirmasi',
                'diajukan_oleh' => null,
                'dikonfirmasi_oleh' => $bendahara->id,
                'tanggal' => Carbon::now(),
            ]);

            $namaWarga = $tagihan->warga->nama_kk;
            $keteranganIuran = 'Iuran Periode '.$tagihan->periode.' - '.$namaWarga.($keterangan ? ' ('.$keterangan.')' : '');

            Iuran::create([
                'pembayaran_id' => $pembayaran->id,
                'jumlah' => $jumlah,
                'tanggal' => Carbon::today()->toDateString(),
                'keterangan' => $keteranganIuran,
                'status' => 'disetujui',
                'dibuat_oleh' => $bendahara->id,
                'disetujui_oleh' => $bendahara->id,
            ]);

            $this->catatLog($bendahara, 'Catat Pembayaran Langsung', 'Tagihan #'.$tagihan->id, 'Mencatat pembayaran '.$metode.' Rp '.number_format($jumlah, 0, ',', '.').' untuk '.$namaWarga);

            return $pembayaran;
        });
    }

    public function unggahBuktiTransfer(User $wargaUser, Tagihan $tagihan, int $jumlah, string $buktiPath): Pembayaran
    {
        if ($tagihan->isLunas()) {
            throw new DomainException('Tagihan sudah lunas dan tidak dapat menerima pembayaran tambahan.');
        }

        $sisa = $tagihan->sisa;
        if ($jumlah > $sisa) {
            throw new DomainException('Jumlah pembayaran melebihi sisa tagihan.');
        }

        return DB::transaction(function () use ($wargaUser, $tagihan, $jumlah, $buktiPath) {
            $pembayaran = Pembayaran::create([
                'tagihan_id' => $tagihan->id,
                'jumlah' => $jumlah,
                'metode' => 'transfer',
                'bukti' => $buktiPath,
                'status' => 'menunggu',
                'diajukan_oleh' => $wargaUser->id,
                'tanggal' => Carbon::now(),
            ]);

            $this->catatLog($wargaUser, 'Unggah Bukti Transfer', 'Tagihan #'.$tagihan->id, 'Mengunggah bukti transfer sebesar Rp '.number_format($jumlah, 0, ',', '.'));

            return $pembayaran;
        });
    }

    public function konfirmasiPembayaran(User $bendahara, Pembayaran $pembayaran): void
    {
        if ($pembayaran->status !== 'menunggu') {
            throw new DomainException('Pembayaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($bendahara, $pembayaran) {
            $tagihan = $pembayaran->tagihan()->lockForUpdate()->first();

            $tagihan->bayar($pembayaran->jumlah);

            $pembayaran->status = 'dikonfirmasi';
            $pembayaran->dikonfirmasi_oleh = $bendahara->id;
            $pembayaran->save();

            $namaWarga = $tagihan->warga->nama_kk;
            $keteranganIuran = 'Iuran Periode '.$tagihan->periode.' - '.$namaWarga.' (Transfer dikonfirmasi)';

            Iuran::create([
                'pembayaran_id' => $pembayaran->id,
                'jumlah' => $pembayaran->jumlah,
                'tanggal' => Carbon::today()->toDateString(),
                'keterangan' => $keteranganIuran,
                'bukti' => $pembayaran->bukti,
                'status' => 'disetujui',
                'dibuat_oleh' => $bendahara->id,
                'disetujui_oleh' => $bendahara->id,
            ]);

            $this->catatLog($bendahara, 'Konfirmasi Pembayaran Transfer', 'Pembayaran #'.$pembayaran->id, 'Konfirmasi transfer Rp '.number_format($pembayaran->jumlah, 0, ',', '.').' dari '.$namaWarga);
        });
    }

    public function tolakPembayaran(User $bendahara, Pembayaran $pembayaran, string $alasan): void
    {
        if ($pembayaran->status !== 'menunggu') {
            throw new DomainException('Pembayaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($bendahara, $pembayaran, $alasan) {
            $pembayaran->status = 'ditolak';
            $pembayaran->dikonfirmasi_oleh = $bendahara->id;
            $pembayaran->catatan_penolakan = $alasan;
            $pembayaran->save();

            $namaWarga = $pembayaran->tagihan->warga->nama_kk ?? 'Warga';
            $this->catatLog($bendahara, 'Tolak Pembayaran Transfer', 'Pembayaran #'.$pembayaran->id, 'Menolak transfer dari '.$namaWarga.': '.$alasan);
        });
    }

    protected function catatLog(?User $user, string $aksi, string $objek, ?string $keterangan = null): void
    {
        ActivityLog::create([
            'user_id' => $user?->id,
            'aksi' => $aksi,
            'objek' => $objek,
            'keterangan' => $keterangan,
            'waktu' => Carbon::now(),
        ]);
    }
}
