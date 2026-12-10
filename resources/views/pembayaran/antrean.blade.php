@extends('layouts.app', ['title' => 'Antrean Verifikasi Pembayaran Transfer'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Antrean Verifikasi Transfer Warga</h1>
            <p class="text-sm text-slate-500">Periksa bukti transfer rekening yang diunggah warga sebelum dimasukkan ke dalam saldo kas RT</p>
        </div>
        <a href="{{ route('pembayaran.catat-langsung') }}" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg font-medium text-xs shadow-xs transition">
            + Catat Pembayaran Tunai
        </a>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        @if($antrean->isEmpty())
            <div class="p-12 text-center text-slate-500">
                <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3 font-bold text-xl">&check;</div>
                <h3 class="font-bold text-slate-800 text-base">Antrean Bersih</h3>
                <p class="text-xs text-slate-400 mt-1">Tidak ada bukti transfer warga yang menunggu konfirmasi saat ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tanggal Upload</th>
                            <th class="px-5 py-3 font-semibold">Nama Warga</th>
                            <th class="px-5 py-3 font-semibold">Periode Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Nominal Transfer</th>
                            <th class="px-5 py-3 font-semibold">Foto Bukti Transfer</th>
                            <th class="px-5 py-3 font-semibold text-right">Verifikasi Bendahara</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($antrean as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $item->tanggal->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3.5">
                                <div class="font-bold text-slate-900">{{ $item->tagihan->warga->nama_kk }}</div>
                                <div class="text-xs text-slate-500">{{ $item->tagihan->warga->no_hp }}</div>
                            </td>
                            <td class="px-5 py-3.5 font-medium text-slate-700">Periode {{ $item->tagihan->periode }}</td>
                            <td class="px-5 py-3.5 font-bold text-emerald-800">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                @if($item->bukti)
                                    <a href="{{ route('bukti.show', ['path' => $item->bukti]) }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center space-x-1.5 px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-xs font-medium transition">
                                        <span>Buka Foto Bukti</span>
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Tanpa Bukti</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <form action="{{ route('pembayaran.konfirmasi', $item) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Konfirmasi transfer Rp {{ number_format($item->jumlah, 0, ',', '.') }} dari {{ $item->tagihan->warga->nama_kk }}?')"
                                            class="text-xs px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded font-medium transition shadow-xs">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <button type="button" onclick="document.getElementById('modal-tolak-antrean-{{ $item->id }}').classList.remove('hidden')"
                                        class="text-xs px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 rounded font-medium transition">
                                        Tolak
                                    </button>
                                </div>

                                <!-- Modal Penolakan Bukti Transfer -->
                                <div id="modal-tolak-antrean-{{ $item->id }}" class="hidden fixed inset-0 bg-slate-900/40 z-50 flex items-center justify-center p-4">
                                    <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-lg border border-slate-200 text-left">
                                        <h3 class="font-bold text-slate-900 text-sm mb-1">Tolak Pembayaran Transfer</h3>
                                        <p class="text-xs text-slate-500 mb-3">Tuliskan alasan mengapa bukti transfer ditolak:</p>
                                        <form action="{{ route('pembayaran.tolak', $item) }}" method="POST">
                                            @csrf
                                            <input type="text" name="catatan_penolakan" required placeholder="Contoh: Bukti buram / mutasi rekening tidak masuk"
                                                class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg mb-3">
                                            <div class="flex justify-end space-x-2">
                                                <button type="button" onclick="document.getElementById('modal-tolak-antrean-{{ $item->id }}').classList.add('hidden')"
                                                    class="text-xs px-3 py-1.5 bg-slate-100 text-slate-700 rounded font-medium">Batal</button>
                                                <button type="submit" class="text-xs px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded font-medium">Simpan Penolakan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($antrean->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $antrean->links() }}
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
