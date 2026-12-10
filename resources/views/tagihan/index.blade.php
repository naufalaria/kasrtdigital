@extends('layouts.app', ['title' => 'Daftar Tagihan Iuran'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Daftar Tagihan Iuran Warga</h1>
            <p class="text-sm text-slate-500">Pantau status pembayaran iuran bulanan seluruh warga RT</p>
        </div>

        @if(auth()->user()->isBendahara())
        <div class="flex items-center space-x-2">
            <button type="button" onclick="document.getElementById('modal-generate-tagihan').classList.remove('hidden')"
                class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg font-medium text-xs shadow-xs transition">
                + Buat Tagihan Bulanan Otomatis
            </button>
        </div>

        <!-- Modal Generate Tagihan -->
        <div id="modal-generate-tagihan" class="hidden fixed inset-0 bg-slate-900/40 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-lg border border-slate-200">
                <h3 class="font-bold text-slate-900 text-sm mb-1">Generate Tagihan Bulanan</h3>
                <p class="text-xs text-slate-500 mb-3">Sistem akan membuat tagihan untuk semua warga aktif yang belum memiliki tagihan pada periode ini.</p>
                <form action="{{ route('tagihan.generate') }}" method="POST">
                    @csrf
                    <label for="periode" class="block text-xs font-medium text-slate-700 mb-1">Pilih Periode (YYYY-MM)</label>
                    <input type="month" id="periode" name="periode" value="{{ date('Y-m') }}" required
                        class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg mb-4">
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="document.getElementById('modal-generate-tagihan').classList.add('hidden')"
                            class="text-xs px-3 py-1.5 bg-slate-100 text-slate-700 rounded font-medium">Batal</button>
                        <button type="submit" class="text-xs px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium">Proses Pembuatan</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Filter -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('tagihan.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama warga atau no. HP..."
                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="sm:w-44">
                <select name="periode" class="w-full text-xs px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Periode</option>
                    @foreach($daftarPeriode as $p)
                        <option value="{{ $p }}" {{ request('periode') === $p ? 'selected' : '' }}>{{ $p }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:w-44">
                <select name="status" class="w-full text-xs px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="dibayar_sebagian" {{ request('status') === 'dibayar_sebagian' ? 'selected' : '' }}>Dibayar Sebagian</option>
                    <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="menunggak" {{ request('status') === 'menunggak' ? 'selected' : '' }}>Menunggak</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-medium transition">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'periode', 'status']))
                    <a href="{{ route('tagihan.index') }}" class="px-3 py-2.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-medium transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Tagihan -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Warga</th>
                        <th class="px-5 py-3 font-semibold">Periode</th>
                        <th class="px-5 py-3 font-semibold">Jatuh Tempo</th>
                        <th class="px-5 py-3 font-semibold">Jumlah</th>
                        <th class="px-5 py-3 font-semibold">Terbayar</th>
                        <th class="px-5 py-3 font-semibold">Sisa</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tagihanList as $tagihan)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $tagihan->warga->nama_kk }}</div>
                            <div class="text-xs text-slate-500">{{ $tagihan->warga->no_hp }}</div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-slate-800">{{ $tagihan->periode }}</td>
                        <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                        <td class="px-5 py-3.5 font-medium">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-emerald-700">Rp {{ number_format($tagihan->terbayar, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $tagihan->badge_class }}">
                                {{ $tagihan->status_label }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center space-x-1.5">
                                <a href="{{ route('tagihan.show', $tagihan) }}" class="text-xs px-2.5 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded font-medium transition">
                                    Detail
                                </a>
                                @if(auth()->user()->isBendahara() && !$tagihan->isLunas())
                                    <a href="{{ route('pembayaran.catat-langsung', ['tagihan_id' => $tagihan->id]) }}" class="text-xs px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium transition">
                                        Catat Bayar
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-slate-500">
                            Tidak ada data tagihan yang sesuai dengan kriteria filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tagihanList->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $tagihanList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
