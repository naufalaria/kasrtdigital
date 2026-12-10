@extends('layouts.app', ['title' => 'Tambah Data Warga'])

@section('content')
<div class="max-w-2xl mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Tambah Warga Baru</h1>
                <p class="text-xs text-slate-500 mt-1">Daftarkan Kepala Keluarga ke dalam database kas RT</p>
            </div>
            <a href="{{ route('warga.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('warga.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="nama_kk" class="block text-sm font-medium text-slate-700 mb-1">Nama Kepala Keluarga</label>
                <input type="text" id="nama_kk" name="nama_kk" value="{{ old('nama_kk') }}" required
                    placeholder="Contoh: Bpk. Bambang Sutrisno"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                        placeholder="Contoh: 08123456789"
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="jumlah_anggota" class="block text-sm font-medium text-slate-700 mb-1">Jumlah Anggota Keluarga</label>
                    <input type="number" id="jumlah_anggota" name="jumlah_anggota" value="{{ old('jumlah_anggota', 1) }}" min="1" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1">Alamat / Nomor Rumah</label>
                <textarea id="alamat" name="alamat" rows="2" required placeholder="Contoh: Jl. Mawar No. 12 Blok B"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('alamat') }}</textarea>
            </div>

            <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200">
                <label class="flex items-start space-x-3 cursor-pointer">
                    <input type="checkbox" name="buat_akun" value="1" {{ old('buat_akun') ? 'checked' : '' }}
                        class="mt-1 rounded border-emerald-300 text-emerald-600 focus:ring-emerald-500">
                    <div>
                        <span class="text-sm font-bold text-emerald-950 block">Buat Akun Portal Warga Otomatis</span>
                        <span class="text-xs text-emerald-700">Warga dapat login menggunakan No. HP sebagai username. Sistem akan membuatkan password sementara dan wajib diubah saat login pertama.</span>
                    </div>
                </label>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('warga.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Simpan Data Warga
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
