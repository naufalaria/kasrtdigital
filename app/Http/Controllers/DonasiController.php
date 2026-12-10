<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Services\KasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function __construct(protected KasService $kasService) {}

    public function index(): View
    {
        $donasiList = Donasi::with('pembuat')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15);

        return view('donasi.index', compact('donasiList'));
    }

    public function create(): View
    {
        return view('donasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['required', 'string', 'max:255'],
            'bukti' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ], [
            'jumlah.required' => 'Nominal pemasukan wajib diisi.',
            'tanggal.required' => 'Tanggal wajib diisi.',
            'keterangan.required' => 'Keterangan sumber donasi/pemasukan wajib diisi.',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti-donasi', 'public');
        }

        $validated['bukti'] = $buktiPath;

        $donasi = $this->kasService->catatDonasi($request->user(), $validated);

        return redirect()->route('donasi.index')
            ->with('success', 'Donasi/pemasukan lain sebesar Rp '.number_format($donasi->jumlah, 0, ',', '.').' berhasil dicatat dan menambah saldo kas.');
    }
}
