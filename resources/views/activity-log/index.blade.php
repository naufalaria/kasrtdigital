@extends('layouts.app', ['title' => 'Audit Log Aktivitas'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Audit Log Aktivitas Sistem</h1>
            <p class="text-sm text-slate-500">Rekam jejak setiap perubahan data, persetujuan pengeluaran, dan transaksi kas RT</p>
        </div>
    </div>

    <!-- Filter Pencarian Log -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('activity-log.index') }}" class="flex flex-col gap-3 sm:flex-row">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama aksi, objek, atau keterangan log..."
                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-medium transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('activity-log.index') }}" class="px-3 py-2.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-medium transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Tabel Audit Log -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 font-semibold">Pengguna</th>
                        <th class="px-5 py-3 font-semibold">Aksi</th>
                        <th class="px-5 py-3 font-semibold">Objek</th>
                        <th class="px-5 py-3 font-semibold">Rincian Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3 text-slate-500 text-xs whitespace-nowrap">{{ $log->waktu->format('d/m/Y H:i:s') }}</td>
                        <td class="px-5 py-3 font-medium text-slate-900 whitespace-nowrap">
                            @if($log->user)
                                <span>{{ $log->user->name }}</span>
                                <span class="text-xs text-slate-400 block normal-case">({{ $log->user->role }})</span>
                            @else
                                <span class="text-slate-400 text-xs">Sistem Otomatis</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 font-semibold text-emerald-800">{{ $log->aksi }}</td>
                        <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $log->objek }}</td>
                        <td class="px-5 py-3 text-slate-700 text-xs">{{ $log->keterangan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-slate-500">
                            Belum ada catatan log aktivitas yang tersimpan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
