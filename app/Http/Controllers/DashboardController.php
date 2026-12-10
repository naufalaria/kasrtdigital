<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengeluaran;
use App\Models\Tagihan;
use App\Models\Transaksi;
use App\Services\KasService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected KasService $kasService) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isWarga()) {
            return $this->dashboardWarga($user);
        }

        if ($user->isBendahara()) {
            return $this->dashboardBendahara();
        }

        return $this->dashboardKetua();
    }

    protected function dashboardWarga($user): View
    {
        $warga = $user->warga;
        $tagihanAktif = collect();
        $riwayatPembayaran = collect();
        $totalTunggakan = 0;

        if ($warga) {
            $tagihanAktif = Tagihan::where('warga_id', $warga->id)
                ->orderByDesc('periode')
                ->get();

            $totalTunggakan = $tagihanAktif
                ->whereIn('status', ['belum_bayar', 'dibayar_sebagian', 'menunggak'])
                ->sum(fn (Tagihan $t) => $t->sisa);

            $tagihanIds = $tagihanAktif->pluck('id');
            $riwayatPembayaran = Pembayaran::whereIn('tagihan_id', $tagihanIds)
                ->with('tagihan')
                ->orderByDesc('tanggal')
                ->take(10)
                ->get();
        }

        $saldoKas = $this->kasService->hitungSaldo();

        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $pemasukanBulanIni = Transaksi::whereIn('jenis', ['iuran', 'donasi'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        $pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        return view('dashboard.warga', compact(
            'warga',
            'tagihanAktif',
            'riwayatPembayaran',
            'totalTunggakan',
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni'
        ));
    }

    protected function dashboardBendahara(): View
    {
        $saldoKas = $this->kasService->hitungSaldo();

        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $pemasukanBulanIni = Transaksi::whereIn('jenis', ['iuran', 'donasi'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        $pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        $antreanTransfer = Pembayaran::where('status', 'menunggu')
            ->with(['tagihan.warga', 'diajukanOleh'])
            ->orderBy('tanggal')
            ->get();

        $pengeluaranMenunggu = Pengeluaran::where('status', 'menunggu')
            ->with('pembuat')
            ->orderBy('tanggal')
            ->get();

        $tagihanMenunggakCount = Tagihan::whereIn('status', ['menunggak', 'belum_bayar'])
            ->where('jatuh_tempo', '<', Carbon::today())
            ->count();

        $transaksiTerakhir = Transaksi::where('status', 'disetujui')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('dashboard.bendahara', compact(
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'antreanTransfer',
            'pengeluaranMenunggu',
            'tagihanMenunggakCount',
            'transaksiTerakhir'
        ));
    }

    protected function dashboardKetua(): View
    {
        $saldoKas = $this->kasService->hitungSaldo();

        $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
        $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

        $pemasukanBulanIni = Transaksi::whereIn('jenis', ['iuran', 'donasi'])
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        $pengeluaranBulanIni = Transaksi::where('jenis', 'pengeluaran')
            ->where('status', 'disetujui')
            ->whereBetween('tanggal', [$startOfMonth, $endOfMonth])
            ->sum('jumlah');

        $antreanPersetujuan = Pengeluaran::where('status', 'menunggu')
            ->with('pembuat')
            ->orderBy('tanggal')
            ->get();

        $penunggak = Tagihan::whereIn('status', ['menunggak', 'belum_bayar', 'dibayar_sebagian'])
            ->where('jatuh_tempo', '<', Carbon::today())
            ->with('warga')
            ->get();

        $transaksiTerakhir = Transaksi::where('status', 'disetujui')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('dashboard.ketua', compact(
            'saldoKas',
            'pemasukanBulanIni',
            'pengeluaranBulanIni',
            'antreanPersetujuan',
            'penunggak',
            'transaksiTerakhir'
        ));
    }
}
