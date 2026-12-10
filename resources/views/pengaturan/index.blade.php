@extends('layouts.app', ['title' => 'Pengaturan Kas RT'])

@section('content')
<div class="max-w-2xl mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Pengaturan Kas & Iuran RT</h1>
                <p class="text-xs text-slate-500 mt-1">Konfigurasi nominal baku iuran bulanan dan batas tanggal jatuh tempo</p>
            </div>
            <a href="{{ route('dashboard') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Dashboard
            </a>
        </div>

        <form action="{{ route('pengaturan.update') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="nama_rt" class="block text-sm font-medium text-slate-700 mb-1">Nama Identitas RT / Lingkungan</label>
                <input type="text" id="nama_rt" name="nama_rt" value="{{ old('nama_rt', $pengaturan->nama_rt) }}" required
                    placeholder="Contoh: RT 05 / RW 02 Kelurahan Sukamaju"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nominal_iuran" class="block text-sm font-medium text-slate-700 mb-1">Nominal Iuran Bulanan (Rp)</label>
                    <input type="number" id="nominal_iuran" name="nominal_iuran" value="{{ old('nominal_iuran', $pengaturan->nominal_iuran) }}" min="1000" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-slate-900">
                    <span class="text-xs text-slate-500 mt-1 block">Tarif standar saat auto-generate tagihan</span>
                </div>

                <div>
                    <label for="tanggal_jatuh_tempo" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Jatuh Tempo Tiap Bulan</label>
                    <input type="number" id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" value="{{ old('tanggal_jatuh_tempo', $pengaturan->tanggal_jatuh_tempo) }}" min="1" max="28" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <span class="text-xs text-slate-500 mt-1 block">Tanggal 1 - 28 (lewat tanggal ini menjadi Menunggak)</span>
                </div>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
