@extends('layouts.app', ['title' => 'Ajukan Pengeluaran Kas RT'])

@section('content')
<div class="max-w-2xl mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Ajukan Pengeluaran Kas RT</h1>
                <p class="text-xs text-slate-500 mt-1">Pengajuan pengeluaran kas RT beserta bukti nota fisik</p>
            </div>
            <a href="{{ route('pengeluaran.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Kembali
            </a>
        </div>

        <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-700 mb-5 flex justify-between items-center">
            <span>Saldo Kas RT Saat Ini:</span>
            <strong class="font-bold text-sm text-slate-900">Rp {{ number_format($saldoKas, 0, ',', '.') }}</strong>
        </div>

        <form action="{{ route('pengeluaran.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-1">Nominal Pengeluaran (Rp)</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" min="1" required
                        placeholder="Contoh: 150000"
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-slate-900">
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Pengeluaran</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">Keterangan / Rincian Pengeluaran</label>
                <textarea id="keterangan" name="keterangan" rows="3" required
                    placeholder="Contoh: Pembelian lampu jalan pos ronda 4 buah dan kabel listrik"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('keterangan') }}</textarea>
            </div>

            <div>
                <label for="bukti" class="block text-sm font-medium text-slate-700 mb-1">Foto Bukti Nota / Kwitansi Fisik (Opsional)</label>
                <input type="file" id="bukti" name="bukti" accept="image/jpeg,image/png,image/jpg"
                    class="w-full text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-900">
                <span class="text-xs text-slate-400 mt-1 block">Foto nota pembelian barang / jasa untuk transparansi dan audit kas</span>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('pengeluaran.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Kirim Pengajuan Pengeluaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
