@extends('layouts.app', ['title' => 'Pencatatan Donasi & Pemasukan Lain'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Donasi & Pemasukan Lain</h1>
            <p class="text-sm text-slate-500">Mencatat sumbangan sukarela, sponsor kegiatan, atau penerimaan kas non-iuran</p>
        </div>

        @if(auth()->user()->isBendahara())
        <a href="{{ route('donasi.create') }}" class="px-4 py-2 bg-indigo-700 hover:bg-indigo-800 text-white rounded-lg font-medium text-xs shadow-xs transition inline-flex items-center space-x-1.5 self-start sm:self-auto">
            <span>+ Catat Donasi / Sumbangan</span>
        </a>
        @endif
    </div>

    <!-- Tabel Donasi -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Dicatat Oleh</th>
                        <th class="px-5 py-3 font-semibold">Sumber & Keterangan</th>
                        <th class="px-5 py-3 font-semibold">Nominal</th>
                        <th class="px-5 py-3 font-semibold">Foto Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($donasiList as $donasi)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $donasi->tanggal->format('d/m/Y') }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">{{ $donasi->pembuat->name }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $donasi->keterangan }}</td>
                        <td class="px-5 py-3.5 font-bold text-emerald-700">+Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            @if($donasi->bukti)
                                <a href="{{ route('bukti.show', ['path' => $donasi->bukti]) }}" target="_blank" rel="noopener"
                                    class="text-xs text-indigo-700 hover:underline font-medium">
                                    Lihat Lampiran
                                </a>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">
                            Belum ada riwayat donasi atau pemasukan lain yang dicatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($donasiList->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $donasiList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
