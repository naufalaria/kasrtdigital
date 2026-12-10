@extends('layouts.app', ['title' => 'Laporan Kas Tahunan'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $dataLaporan['judul'] }} Tahun {{ $tahun }}</h1>
            <p class="text-sm text-slate-500">{{ $dataLaporan['pengaturan']->nama_rt }} &bull; Rekapitulasi per bulan</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('laporan.tahunan.export.pdf', ['tahun' => $tahun]) }}" target="_blank"
                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-medium text-xs shadow-xs transition">
                Unduh Laporan PDF
            </a>
            <a href="{{ route('laporan.bulanan') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-xs transition">
                &larr; Laporan Bulanan
            </a>
        </div>
    </div>

    <!-- Pemilih Tahun -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('laporan.tahunan') }}" class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-semibold text-slate-600">Pilih Tahun:</span>
            <select name="tahun" onchange="this.form.submit()" class="text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- Ringkasan Saldo Tahunan -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Saldo Awal Tahun</span>
            <span class="text-xl font-bold text-slate-800 mt-1 block">
                Rp {{ number_format($dataLaporan['saldo_awal'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Total Pemasukan Setahun</span>
            <span class="text-xl font-bold text-emerald-700 mt-1 block">
                +Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Total Pengeluaran Setahun</span>
            <span class="text-xl font-bold text-rose-700 mt-1 block">
                -Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-emerald-800 text-white p-4 rounded-xl shadow-xs">
            <span class="text-xs font-medium text-emerald-200 block">Saldo Akhir Tahun</span>
            <span class="text-xl font-extrabold mt-1 block">
                Rp {{ number_format($dataLaporan['saldo_akhir'], 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Rekapitulasi Per Bulan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">Rekapitulasi Arus Kas Bulanan (Tahun {{ $tahun }})</h2>
            <p class="text-xs text-slate-500">Perbandingan pemasukan, pengeluaran, dan surplus/defisit per bulan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Bulan</th>
                        <th class="px-5 py-3 font-semibold text-right">Pemasukan</th>
                        <th class="px-5 py-3 font-semibold text-right">Pengeluaran</th>
                        <th class="px-5 py-3 font-semibold text-right">Selisih (Net)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($dataLaporan['rekap_bulanan'] as $item)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3 font-bold text-slate-900">{{ $item['bulan'] }}</td>
                        <td class="px-5 py-3 text-right text-emerald-700 font-medium">Rp {{ number_format($item['pemasukan'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right text-rose-700 font-medium">Rp {{ number_format($item['pengeluaran'], 0, ',', '.') }}</td>
                        <td class="px-5 py-3 text-right font-bold {{ $item['selisih'] >= 0 ? 'text-emerald-800' : 'text-rose-800' }}">
                            {{ $item['selisih'] >= 0 ? '+' : '' }}Rp {{ number_format($item['selisih'], 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
