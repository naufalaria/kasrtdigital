<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class WargaController extends Controller
{
    public function index(Request $request): View
    {
        $query = Warga::with('user');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kk', 'like', "%{$keyword}%")
                    ->orWhere('no_hp', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $status = $request->status === 'aktif';
            $query->where('aktif', $status);
        }

        $wargaList = $query->orderBy('nama_kk')->paginate(15)->withQueryString();

        return view('warga.index', compact('wargaList'));
    }

    public function create(): View
    {
        return view('warga.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kk' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'jumlah_anggota' => ['required', 'integer', 'min:1'],
            'buat_akun' => ['nullable', 'boolean'],
        ]);

        $userId = null;
        $tempPassword = null;

        if ($request->boolean('buat_akun')) {
            $request->validate([
                'no_hp' => ['unique:users,no_hp'],
            ], [
                'no_hp.unique' => 'Nomor HP ini sudah terdaftar sebagai akun pengguna.',
            ]);

            $tempPassword = 'warga'.rand(1000, 9999);
            $user = User::create([
                'name' => $validated['nama_kk'],
                'no_hp' => $validated['no_hp'],
                'password' => Hash::make($tempPassword),
                'role' => 'warga',
                'aktif' => true,
                'wajib_ganti_password' => true,
            ]);

            $userId = $user->id;
        }

        $warga = Warga::create([
            'user_id' => $userId,
            'nama_kk' => $validated['nama_kk'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'jumlah_anggota' => $validated['jumlah_anggota'],
            'aktif' => true,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Tambah Data Warga',
            'objek' => 'Warga #'.$warga->id,
            'keterangan' => 'Menambahkan data warga: '.$warga->nama_kk,
            'waktu' => Carbon::now(),
        ]);

        $message = "Data warga {$warga->nama_kk} berhasil disimpan.";
        if ($tempPassword) {
            $message .= " Akun login dibuat dengan No. HP: {$warga->no_hp} dan Password Sementara: {$tempPassword}";
        }

        return redirect()->route('warga.index')->with('success', $message);
    }

    public function edit(Warga $warga): View
    {
        return view('warga.edit', compact('warga'));
    }

    public function update(Request $request, Warga $warga): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kk' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'jumlah_anggota' => ['required', 'integer', 'min:1'],
        ]);

        $warga->update($validated);

        if ($warga->user) {
            $warga->user->update([
                'name' => $validated['nama_kk'],
                'no_hp' => $validated['no_hp'],
            ]);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Ubah Data Warga',
            'objek' => 'Warga #'.$warga->id,
            'keterangan' => 'Memperbarui data warga: '.$warga->nama_kk,
            'waktu' => Carbon::now(),
        ]);

        return redirect()->route('warga.index')->with('success', "Data warga {$warga->nama_kk} berhasil diperbarui.");
    }

    public function toggleStatus(Request $request, Warga $warga): RedirectResponse
    {
        $warga->aktif = ! $warga->aktif;
        $warga->save();

        if ($warga->user) {
            $warga->user->aktif = $warga->aktif;
            $warga->user->save();
        }

        $statusStr = $warga->aktif ? 'diaktifkan' : 'dinonaktifkan (pindah)';

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Ubah Status Warga',
            'objek' => 'Warga #'.$warga->id,
            'keterangan' => "Status warga {$warga->nama_kk} diubah menjadi {$statusStr}",
            'waktu' => Carbon::now(),
        ]);

        return back()->with('success', "Warga {$warga->nama_kk} berhasil {$statusStr}.");
    }

    public function buatAkun(Request $request, Warga $warga): RedirectResponse
    {
        if ($warga->user) {
            return back()->with('error', 'Warga ini sudah memiliki akun.');
        }

        $exists = User::where('no_hp', $warga->no_hp)->exists();
        if ($exists) {
            return back()->with('error', "Nomor HP {$warga->no_hp} sudah dipakai akun lain. Silakan ubah nomor HP terlebih dahulu.");
        }

        $tempPassword = 'warga'.rand(1000, 9999);
        $user = User::create([
            'name' => $warga->nama_kk,
            'no_hp' => $warga->no_hp,
            'password' => Hash::make($tempPassword),
            'role' => 'warga',
            'aktif' => $warga->aktif,
            'wajib_ganti_password' => true,
        ]);

        $warga->user_id = $user->id;
        $warga->save();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Buat Akun Warga',
            'objek' => 'User #'.$user->id,
            'keterangan' => "Membuat akun untuk {$warga->nama_kk} ({$warga->no_hp})",
            'waktu' => Carbon::now(),
        ]);

        return back()->with('success', "Akun untuk {$warga->nama_kk} berhasil dibuat. Username (No. HP): {$warga->no_hp} | Password Sementara: {$tempPassword}");
    }

    public function resetPassword(Request $request, Warga $warga): RedirectResponse
    {
        if (! $warga->user) {
            return back()->with('error', 'Warga ini belum memiliki akun.');
        }

        $tempPassword = 'reset'.rand(1000, 9999);
        $warga->user->update([
            'password' => Hash::make($tempPassword),
            'wajib_ganti_password' => true,
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'aksi' => 'Reset Password Warga',
            'objek' => 'User #'.$warga->user->id,
            'keterangan' => "Reset password akun {$warga->nama_kk}",
            'waktu' => Carbon::now(),
        ]);

        return back()->with('success', "Password untuk {$warga->nama_kk} berhasil direset. Password Sementara: {$tempPassword}");
    }
}
