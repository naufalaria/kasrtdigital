<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $pengaturan = Pengaturan::ambil();

        return view('pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_rt' => ['required', 'string', 'max:255'],
            'nominal_iuran' => ['required', 'integer', 'min:1000'],
            'tanggal_jatuh_tempo' => ['required', 'integer', 'between:1,28'],
        ], [
            'nama_rt.required' => 'Nama RT wajib diisi.',
            'nominal_iuran.required' => 'Nominal iuran wajib diisi.',
            'nominal_iuran.min' => 'Nominal iuran minimal Rp 1.000.',
            'tanggal_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
            'tanggal_jatuh_tempo.between' => 'Tanggal jatuh tempo harus antara tanggal 1 sampai 28.',
        ]);

        $pengaturan = Pengaturan::ambil();
        $pengaturan->update($validated);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Update Pengaturan',
            'objek' => 'Pengaturan Kas',
            'keterangan' => 'Memperbarui aturan iuran dan jatuh tempo RT',
            'waktu' => Carbon::now(),
        ]);

        return back()->with('success', 'Pengaturan kas dan iuran RT berhasil disimpan.');
    }
}
