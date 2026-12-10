<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Services\KasService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PengeluaranController extends Controller
{
    public function __construct(protected KasService $kasService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Pengeluaran::class);

        $query = Pengeluaran::with(['pembuat', 'penyetuju']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengeluaranList = $query->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $saldoKas = $this->kasService->hitungSaldo();

        return view('pengeluaran.index', compact('pengeluaranList', 'saldoKas'));
    }

    public function create(): View
    {
        Gate::authorize('create', Pengeluaran::class);

        $saldoKas = $this->kasService->hitungSaldo();

        return view('pengeluaran.create', compact('saldoKas'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Pengeluaran::class);

        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'bukti' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ], [
            'jumlah.required' => 'Nominal pengeluaran wajib diisi.',
            'tanggal.required' => 'Tanggal pengeluaran wajib diisi.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'bukti.image' => 'Nota harus berupa file gambar.',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('nota-pengeluaran', 'public');
        }

        $validated['bukti'] = $buktiPath;

        $pengeluaran = $this->kasService->ajukanPengeluaran($request->user(), $validated);

        return redirect()->route('pengeluaran.index')
            ->with('success', 'Pengajuan pengeluaran sebesar Rp '.number_format($pengeluaran->jumlah, 0, ',', '.').' berhasil dibuat. Menunggu persetujuan Ketua RT.');
    }

    public function setujui(Request $request, Pengeluaran $pengeluaran): RedirectResponse
    {
        Gate::authorize('setujui', $pengeluaran);

        $catatan = $request->input('catatan');

        try {
            $this->kasService->setujuiPengeluaran($request->user(), $pengeluaran, $catatan);

            return back()->with('success', 'Pengeluaran berhasil disetujui dan kas telah dipotong.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tolak(Request $request, Pengeluaran $pengeluaran): RedirectResponse
    {
        Gate::authorize('tolak', $pengeluaran);

        $request->validate([
            'catatan' => ['required', 'string', 'max:255'],
        ], [
            'catatan.required' => 'Catatan penolakan wajib diisi.',
        ]);

        try {
            $this->kasService->tolakPengeluaran($request->user(), $pengeluaran, $request->catatan);

            return back()->with('success', 'Pengeluaran berhasil ditolak.');
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
