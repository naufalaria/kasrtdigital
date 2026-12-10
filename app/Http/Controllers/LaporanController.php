<?php

namespace App\Http\Controllers;

use App\Services\Laporan\LaporanBulanan;
use App\Services\Laporan\LaporanTahunan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function bulanan(Request $request): View
    {
        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        $laporanService = new LaporanBulanan($bulan, $tahun);
        $dataLaporan = $laporanService->generate();

        return view('laporan.bulanan', compact('dataLaporan', 'bulan', 'tahun'));
    }

    public function tahunan(Request $request): View
    {
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        $laporanService = new LaporanTahunan($tahun);
        $dataLaporan = $laporanService->generate();

        return view('laporan.tahunan', compact('dataLaporan', 'tahun'));
    }

    public function exportPdf(Request $request): Response
    {
        $bulan = (int) $request->input('bulan', Carbon::now()->month);
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        $laporanService = new LaporanBulanan($bulan, $tahun);
        $dataLaporan = $laporanService->generate();

        $pdf = Pdf::loadView('laporan.pdf-bulanan', compact('dataLaporan', 'bulan', 'tahun'))
            ->setPaper('a4', 'portrait');

        $namaFile = sprintf('Laporan-Kas-RT-%04d-%02d.pdf', $tahun, $bulan);

        return $pdf->download($namaFile);
    }

    public function exportPdfTahunan(Request $request): Response
    {
        $tahun = (int) $request->input('tahun', Carbon::now()->year);

        $laporanService = new LaporanTahunan($tahun);
        $dataLaporan = $laporanService->generate();

        $pdf = Pdf::loadView('laporan.pdf-tahunan', compact('dataLaporan', 'tahun'))
            ->setPaper('a4', 'portrait');

        $namaFile = sprintf('Laporan-Kas-Tahunan-%04d.pdf', $tahun);

        return $pdf->download($namaFile);
    }
}
