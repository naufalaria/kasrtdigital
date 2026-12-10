@extends('layouts.app', ['title' => 'Catat Donasi & Pemasukan Lain'])

@section('content')
<div class="max-w-2xl mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Catat Donasi / Pemasukan Lain</h1>
                <p class="text-xs text-slate-500 mt-1">Penerimaan dana kas non-iuran warga</p>
            </div>
            <a href="{{ route('donasi.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-1">Nominal Donasi (Rp)</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required
                        placeholder="Contoh: 500000"
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-slate-900">
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Penerimaan</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">Keterangan / Sumber Donasi</label>
                <textarea id="keterangan" name="keterangan" rows="3" required
                    placeholder="Contoh: Sumbangan sukarela dari H. Ahmad untuk renovasi gapura RT"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <label for="bukti" class="block text-sm font-medium text-slate-700 mb-1">Foto Bukti Penerimaan / Nota Transfer (Opsional)</label>
                <input type="file" id="bukti" name="bukti" accept="image/jpeg,image/png,image/jpg"
                    class="w-full text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-700 file:text-white hover:file:bg-indigo-800">
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('donasi.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-700 hover:bg-indigo-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Simpan & Tambah Kas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
