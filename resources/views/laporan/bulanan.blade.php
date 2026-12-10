@extends('layouts.app', ['title' => 'Laporan Kas Bulanan'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $dataLaporan['judul'] }}</h1>
            <p class="text-sm text-slate-500">Periode: <strong>{{ $dataLaporan['periode'] }}</strong> &bull; {{ $dataLaporan['pengaturan']->nama_rt }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('laporan.export.pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}" target="_blank"
                class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-medium text-xs shadow-xs transition inline-flex items-center space-x-1.5">
                <span>Unduh Laporan PDF</span>
            </a>
            <a href="{{ route('laporan.tahunan', ['tahun' => $tahun]) }}"
                class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium text-xs transition">
                Laporan Tahunan &rarr;
            </a>
        </div>
    </div>

    <!-- Pemilih Periode -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('laporan.bulanan') }}" class="flex flex-wrap items-center gap-3">
            <span class="text-xs font-semibold text-slate-600">Pilih Periode Laporan:</span>
            <select name="bulan" class="text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                        {{ Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                    </option>
                @endfor
            </select>

            <select name="tahun" class="text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>

            <button type="submit" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-medium transition">
                Tampilkan
            </button>
        </form>
    </div>

    <!-- Ringkasan Saldo (Acceptance Criteria Section 14) -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Saldo Awal Bulan</span>
            <span class="text-xl font-bold text-slate-800 mt-1 block">
                Rp {{ number_format($dataLaporan['saldo_awal'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Total Pemasukan</span>
            <span class="text-xl font-bold text-emerald-700 mt-1 block">
                +Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            <span class="text-xs font-medium text-slate-500 block">Total Pengeluaran</span>
            <span class="text-xl font-bold text-rose-700 mt-1 block">
                -Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}
            </span>
        </div>

        <div class="bg-emerald-800 text-white p-4 rounded-xl shadow-xs">
            <span class="text-xs font-medium text-emerald-200 block">Saldo Akhir Kas</span>
            <span class="text-xl font-extrabold mt-1 block">
                Rp {{ number_format($dataLaporan['saldo_akhir'], 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Rincian Pemasukan & Pengeluaran -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Pemasukan -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-emerald-50/50 flex justify-between items-center">
                <h3 class="font-bold text-slate-900 text-sm">Pemasukan Kas ({{ $dataLaporan['pemasukan']->count() }} Transaksi)</h3>
                <span class="text-xs font-bold text-emerald-800">Total: Rp {{ number_format($dataLaporan['total_pemasukan'], 0, ',', '.') }}</span>
            </div>
            @if($dataLaporan['pemasukan']->isEmpty())
                <div class="p-6 text-center text-xs text-slate-500">Tidak ada pemasukan kas pada periode ini.</div>
            @else
                <div class="overflow-x-auto max-h-96">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2 font-semibold">Tgl</th>
                                <th class="px-4 py-2 font-semibold">Jenis</th>
                                <th class="px-4 py-2 font-semibold">Keterangan</th>
                                <th class="px-4 py-2 font-semibold text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($dataLaporan['pemasukan'] as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2 text-slate-500 whitespace-nowrap">{{ $item->tanggal->format('d/m') }}</td>
                                <td class="px-4 py-2 normal-case font-medium text-emerald-700">{{ $item->jenis }}</td>
                                <td class="px-4 py-2 text-slate-800">{{ $item->keterangan }}</td>
                                <td class="px-4 py-2 text-right font-bold text-slate-900 whitespace-nowrap">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Pengeluaran -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-slate-200 bg-rose-50/50 flex justify-between items-center">
                <h3 class="font-bold text-slate-900 text-sm">Pengeluaran Kas ({{ $dataLaporan['pengeluaran']->count() }} Transaksi)</h3>
                <span class="text-xs font-bold text-rose-800">Total: Rp {{ number_format($dataLaporan['total_pengeluaran'], 0, ',', '.') }}</span>
            </div>
            @if($dataLaporan['pengeluaran']->isEmpty())
                <div class="p-6 text-center text-xs text-slate-500">Tidak ada pengeluaran kas pada periode ini.</div>
            @else
                <div class="overflow-x-auto max-h-96">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-2 font-semibold">Tgl</th>
                                <th class="px-4 py-2 font-semibold">Keterangan</th>
                                <th class="px-4 py-2 font-semibold">Penyetuju</th>
                                <th class="px-4 py-2 font-semibold text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($dataLaporan['pengeluaran'] as $item)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-2 text-slate-500 whitespace-nowrap">{{ $item->tanggal->format('d/m') }}</td>
                                <td class="px-4 py-2 text-slate-800">{{ $item->keterangan }}</td>
                                <td class="px-4 py-2 text-slate-500">{{ $item->penyetuju->name ?? '-' }}</td>
                                <td class="px-4 py-2 text-right font-bold text-rose-700 whitespace-nowrap">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Daftar Warga Menunggak pada Periode Ini (FR-51) -->
    @if(auth()->user()->isBendahara() || auth()->user()->isKetua())
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-900">Daftar Tagihan Menunggak / Belum Lunas (Periode {{ $dataLaporan['periode'] }})</h3>
                <p class="text-xs text-slate-500">Warga yang masih memiliki kewajiban iuran pada periode ini</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-amber-100 text-amber-900 rounded-full">
                {{ $dataLaporan['penunggak']->count() }} Warga
            </span>
        </div>

        @if($dataLaporan['penunggak']->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                Luar biasa! Seluruh tagihan iuran pada periode ini telah lunas.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama Kepala Keluarga</th>
                            <th class="px-5 py-3 font-semibold">No. WhatsApp</th>
                            <th class="px-5 py-3 font-semibold">Status Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Sudah Dibayar</th>
                            <th class="px-5 py-3 font-semibold">Sisa Tagihan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dataLaporan['penunggak'] as $penunggak)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3 font-bold text-slate-900">{{ $penunggak->warga->nama_kk }}</td>
                            <td class="px-5 py-3 text-slate-600 tabular-nums text-xs">{{ $penunggak->warga->no_hp }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $penunggak->badge_class }}">
                                    {{ $penunggak->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-emerald-700 font-medium">Rp {{ number_format($penunggak->terbayar, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 font-bold text-rose-700">Rp {{ number_format($penunggak->sisa, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
    @endif
</div>
@endsection
