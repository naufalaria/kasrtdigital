@extends('layouts.app', ['title' => 'Pengeluaran Kas'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pengeluaran Kas RT</h1>
            <p class="text-sm text-slate-500">Seluruh pengeluaran wajib melalui persetujuan Ketua RT sebelum memotong saldo kas</p>
        </div>

        @if(auth()->user()->isBendahara())
        <a href="{{ route('pengeluaran.create') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-medium text-xs shadow-xs transition inline-flex items-center space-x-1.5 self-start sm:self-auto">
            <span>+ Ajukan Pengeluaran Baru</span>
        </a>
        @endif
    </div>

    <!-- Filter & Info Saldo -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2 bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex items-center">
            <form method="GET" action="{{ route('pengeluaran.index') }}" class="flex items-center space-x-3 w-full">
                <label for="status" class="text-xs font-semibold text-slate-600 whitespace-nowrap">Filter Status:</label>
                <select id="status" name="status" onchange="this.form.submit()"
                    class="text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 w-full max-w-xs">
                    <option value="">Semua Status Pengeluaran</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan Ketua</option>
                    <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui (Kas Terpotong)</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                @if(request('status'))
                    <a href="{{ route('pengeluaran.index') }}" class="text-xs text-slate-500 hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex justify-between items-center">
            <span class="text-xs text-slate-500 font-medium">Saldo Kas Tersedia:</span>
            <span class="text-base font-bold text-slate-900">Rp {{ number_format($saldoKas, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Tabel Pengeluaran -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Diajukan Oleh</th>
                        <th class="px-5 py-3 font-semibold">Keterangan</th>
                        <th class="px-5 py-3 font-semibold">Nominal</th>
                        <th class="px-5 py-3 font-semibold">Foto Nota</th>
                        <th class="px-5 py-3 font-semibold">Status Persetujuan</th>
                        <th class="px-5 py-3 font-semibold text-right">Otorisasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengeluaranList as $pengeluaran)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $pengeluaran->tanggal->format('d/m/Y') }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-900">{{ $pengeluaran->pembuat->name }}</td>
                        <td class="px-5 py-3.5 text-slate-800">
                            {{ $pengeluaran->keterangan }}
                            @if($pengeluaran->catatan_persetujuan)
                                <div class="text-xs text-slate-500 mt-0.5">Catatan Ketua: {{ $pengeluaran->catatan_persetujuan }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 font-bold text-rose-700">Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            @if($pengeluaran->bukti)
                                <a href="{{ route('bukti.show', ['path' => $pengeluaran->bukti]) }}" target="_blank" rel="noopener"
                                    class="text-xs text-emerald-700 hover:underline font-medium">
                                    Lihat Nota
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tanpa nota</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($pengeluaran->status === 'disetujui')
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800 font-semibold border border-emerald-200">
                                    Disetujui ({{ $pengeluaran->penyetuju->name ?? 'Ketua' }})
                                </span>
                            @elseif($pengeluaran->status === 'menunggu')
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800 font-semibold border border-amber-200">
                                    Menunggu Persetujuan
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs bg-rose-100 text-rose-800 font-semibold border border-rose-200">
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($pengeluaran->status === 'menunggu' && auth()->user()->isKetua() && auth()->user()->id !== $pengeluaran->dibuat_oleh)
                                <div class="inline-flex items-center space-x-1.5">
                                    <form action="{{ route('pengeluaran.setujui', $pengeluaran) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Setujui pengeluaran kas ini? Saldo akan dipotong otomatis.')"
                                            class="text-xs px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium transition">
                                            Setujui
                                        </button>
                                    </form>

                                    <button type="button" onclick="document.getElementById('modal-tolak-{{ $pengeluaran->id }}').classList.remove('hidden')"
                                        class="text-xs px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 rounded font-medium transition">
                                        Tolak
                                    </button>
                                </div>

                                <!-- Modal Penolakan -->
                                <div id="modal-tolak-{{ $pengeluaran->id }}" class="hidden fixed inset-0 bg-slate-900/40 z-50 flex items-center justify-center p-4">
                                    <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-lg border border-slate-200 text-left">
                                        <h3 class="font-bold text-slate-900 text-sm mb-1">Tolak Pengeluaran Kas</h3>
                                        <p class="text-xs text-slate-500 mb-3">Tuliskan alasan penolakan untuk bendahara:</p>
                                        <form action="{{ route('pengeluaran.tolak', $pengeluaran) }}" method="POST">
                                            @csrf
                                            <input type="text" name="catatan" required placeholder="Contoh: Saldo kas dialokasikan untuk keperluan lain"
                                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg mb-3">
                                            <div class="flex justify-end space-x-2">
                                                <button type="button" onclick="document.getElementById('modal-tolak-{{ $pengeluaran->id }}').classList.add('hidden')"
                                                    class="text-xs px-3 py-1.5 bg-slate-100 text-slate-700 rounded font-medium">Batal</button>
                                                <button type="submit" class="text-xs px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded font-medium">Tolak Pengeluaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                            Belum ada riwayat pengeluaran kas yang tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pengeluaranList->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $pengeluaranList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
