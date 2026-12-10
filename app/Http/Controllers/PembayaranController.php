<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Services\KasService;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function __construct(protected KasService $kasService) {}

    public function antrean(): View
    {
        Gate::authorize('viewAny', Pembayaran::class);

        $antrean = Pembayaran::where('status', 'menunggu')
            ->with(['tagihan.warga', 'diajukanOleh'])
            ->orderBy('tanggal')
            ->paginate(15);

        return view('pembayaran.antrean', compact('antrean'));
    }

    public function createLangsung(Request $request): View
    {
        Gate::authorize('create', Pembayaran::class);

        $selectedTagihanId = $request->query('tagihan_id');
        $tagihanSelected = $selectedTagihanId ? Tagihan::with('warga')->find($selectedTagihanId) : null;

        $daftarTagihan = Tagihan::whereIn('status', ['belum_bayar', 'dibayar_sebagian', 'menunggak'])
            ->with('warga')
            ->orderBy('periode', 'desc')
            ->get();

        return view('pembayaran.catat-langsung', compact('tagihanSelected', 'daftarTagihan'));
    }

    public function storeLangsung(Request $request): RedirectResponse
    {
        Gate::authorize('create', Pembayaran::class);

        $validated = $request->validate([
            'tagihan_id' => ['required', 'exists:tagihan,id'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'metode' => ['required', 'in:tunai,transfer'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'tagihan_id.required' => 'Pilih tagihan yang akan dibayar.',
            'jumlah.required' => 'Nominal pembayaran wajib diisi.',
            'jumlah.min' => 'Nominal pembayaran minimal Rp 1.',
        ]);

        $tagihan = Tagihan::with('warga')->findOrFail($validated['tagihan_id']);

        try {
            $pembayaran = $this->kasService->catatPembayaranLangsung(
                $request->user(),
                $tagihan,
                (int) $validated['jumlah'],
                $validated['metode'],
                $validated['keterangan'] ?? null
            );

            return redirect()->route('tagihan.show', $tagihan)
                ->with('success', 'Pembayaran sebesar Rp '.number_format($pembayaran->jumlah, 0, ',', '.').' berhasil dicatat.');
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }
    }

    public function formUpload(Tagihan $tagihan): View
    {
        Gate::authorize('bayar', $tagihan);

        if ($tagihan->isLunas()) {
            return redirect()->route('tagihan.saya')
                ->with('error', 'Tagihan ini sudah lunas.');
        }

        return view('pembayaran.upload-bukti', compact('tagihan'));
    }

    public function uploadBukti(Request $request, Tagihan $tagihan): RedirectResponse
    {
        Gate::authorize('bayar', $tagihan);

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'bukti' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ], [
            'jumlah.required' => 'Nominal pembayaran wajib diisi.',
            'bukti.required' => 'Foto bukti transfer wajib diunggah.',
            'bukti.image' => 'File harus berupa gambar.',
            'bukti.max' => 'Ukuran file maksimal 3 MB.',
        ]);

        try {
            $path = $request->file('bukti')->store('bukti-transfer', 'public');

            $this->kasService->unggahBuktiTransfer(
                $request->user(),
                $tagihan,
                (int) $validated['jumlah'],
                $path
            );

            return redirect()->route('tagihan.saya')
                ->with('success', 'Bukti transfer berhasil diunggah. Menunggu verifikasi dari bendahara.');
        } catch (DomainException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }
    }

    public function konfirmasi(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        Gate::authorize('konfirmasi', $pembayaran);

        try {
            $this->kasService->konfirmasiPembayaran($request->user(), $pembayaran);

            return back()->with('success', 'Pembayaran berhasil dikonfirmasi dan kas telah diperbarui.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tolak(Request $request, Pembayaran $pembayaran): RedirectResponse
    {
        Gate::authorize('tolak', $pembayaran);

        $request->validate([
            'catatan_penolakan' => ['required', 'string', 'max:255'],
        ], [
            'catatan_penolakan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        try {
            $this->kasService->tolakPembayaran($request->user(), $pembayaran, $request->catatan_penolakan);

            return back()->with('success', 'Pembayaran berhasil ditolak dengan catatan.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function kuitansi(Pembayaran $pembayaran): Response
    {
        Gate::authorize('view', $pembayaran);

        if ($pembayaran->status !== 'dikonfirmasi') {
            abort(404, 'Kuitansi hanya tersedia untuk pembayaran yang telah dikonfirmasi.');
        }

        $pembayaran->load(['tagihan.warga', 'dikonfirmasiOleh']);
        $pengaturan = Pengaturan::ambil();

        $pdf = Pdf::loadView('pembayaran.kuitansi-pdf', compact('pembayaran', 'pengaturan'))
            ->setPaper('a5', 'landscape');

        $fileName = 'Kuitansi-'.str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT).'.pdf';

        return $pdf->stream($fileName);
    }
}
