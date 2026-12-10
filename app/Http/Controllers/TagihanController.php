<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Tagihan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TagihanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        if ($user->isWarga()) {
            return $this->saya($request);
        }

        $query = Tagihan::with(['warga', 'pembayaran']);

        if ($request->filled('periode')) {
            $query->where('periode', $request->periode);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->whereHas('warga', function ($q) use ($keyword) {
                $q->where('nama_kk', 'like', "%{$keyword}%")
                    ->orWhere('no_hp', 'like', "%{$keyword}%");
            });
        }

        $tagihanList = $query->orderByDesc('periode')
            ->orderBy('status')
            ->paginate(15)
            ->withQueryString();

        $daftarPeriode = Tagihan::select('periode')->distinct()->orderByDesc('periode')->pluck('periode');

        return view('tagihan.index', compact('tagihanList', 'daftarPeriode'));
    }

    public function show(Tagihan $tagihan): View
    {
        Gate::authorize('view', $tagihan);

        $tagihan->load(['warga', 'pembayaran.dikonfirmasiOleh', 'pembayaran.diajukanOleh']);

        return view('tagihan.show', compact('tagihan'));
    }

    public function saya(Request $request): View
    {
        $user = $request->user();
        $warga = $user->warga;

        $tagihanList = collect();
        if ($warga) {
            $tagihanList = Tagihan::where('warga_id', $warga->id)
                ->with('pembayaran')
                ->orderByDesc('periode')
                ->paginate(12);
        }

        return view('tagihan.saya', compact('tagihanList', 'warga'));
    }

    public function generateManual(Request $request): RedirectResponse
    {
        Gate::authorize('create', Tagihan::class);

        $periode = $request->input('periode', Carbon::now()->format('Y-m'));

        Artisan::call('app:generate-tagihan-bulanan', [
            '--periode' => $periode,
        ]);

        return redirect()->route('tagihan.index', ['periode' => $periode])
            ->with('success', "Proses pembuatan tagihan periode {$periode} selesai dijalankan.");
    }

    public function keringanan(Request $request, Tagihan $tagihan): RedirectResponse
    {
        Gate::authorize('create', Tagihan::class);

        $validated = $request->validate([
            'jumlah_baru' => ['required', 'integer', 'min:0'],
            'alasan' => ['required', 'string', 'max:255'],
        ]);

        $jumlahLama = $tagihan->jumlah;
        $tagihan->jumlah = $validated['jumlah_baru'];
        $tagihan->keterangan = 'Keringanan: '.$validated['alasan'].' (sebelumnya Rp '.number_format($jumlahLama, 0, ',', '.').')';

        if ($tagihan->terbayar >= $tagihan->jumlah) {
            $tagihan->status = 'lunas';
        }

        $tagihan->save();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Keringanan Tagihan',
            'objek' => 'Tagihan #'.$tagihan->id,
            'keterangan' => 'Memberikan keringanan tagihan untuk '.$tagihan->warga->nama_kk.': '.$validated['alasan'],
            'waktu' => Carbon::now(),
        ]);

        return back()->with('success', 'Keringanan tagihan berhasil disimpan.');
    }
}
