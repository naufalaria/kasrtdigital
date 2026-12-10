@extends('layouts.app', ['title' => 'Detail Tagihan Iuran'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Detail Tagihan #{{ $tagihan->id }}</h1>
            <p class="text-xs text-slate-500 mt-1">Periode {{ $tagihan->periode }} &bull; Warga: {{ $tagihan->warga->nama_kk }}</p>
        </div>
        <div class="flex items-center space-x-2">
            @if(auth()->user()->isBendahara() && !$tagihan->isLunas())
                <a href="{{ route('pembayaran.catat-langsung', ['tagihan_id' => $tagihan->id]) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition">
                    + Catat Pembayaran
                </a>
            @endif
            @if(auth()->user()->isWarga() && !$tagihan->isLunas())
                <a href="{{ route('pembayaran.upload.form', $tagihan) }}" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-xs font-medium transition">
                    Unggah Bukti Transfer
                </a>
            @endif
        </div>
    </div>

    <!-- Kartu Informasi Tagihan -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h2 class="text-xs font-bold normal-case tracking-normal text-slate-400 mb-3">Informasi Warga</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Kepala Keluarga:</span>
                        <span class="font-bold text-slate-900">{{ $tagihan->warga->nama_kk }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Nomor WhatsApp:</span>
                        <span class="tabular-nums text-slate-900">{{ $tagihan->warga->no_hp }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Alamat:</span>
                        <span class="text-slate-800 text-right">{{ $tagihan->warga->alamat }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Anggota Keluarga:</span>
                        <span class="text-slate-800">{{ $tagihan->warga->jumlah_anggota }} Jiwa</span>
                    </div>
                </div>
            </div>

            <div>
                <h2 class="text-xs font-bold normal-case tracking-normal text-slate-400 mb-3">Status Tagihan (State Pattern)</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Periode Iuran:</span>
                        <span class="font-semibold text-slate-900">{{ $tagihan->periode }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Jatuh Tempo:</span>
                        <span class="font-medium text-slate-800">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Total Tagihan:</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Sudah Terbayar:</span>
                        <span class="font-bold text-emerald-700">Rp {{ number_format($tagihan->terbayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between border-b border-slate-100 pb-1.5">
                        <span class="text-slate-500">Sisa Tagihan:</span>
                        <span class="font-extrabold text-slate-900 text-base">Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-1">
                        <span class="text-slate-500">Status State:</span>
                        <span class="inline-flex items-center px-3 py-0.5 rounded-full text-xs font-bold border {{ $tagihan->badge_class }}">
                            {{ $tagihan->status_label }}
                        </span>
                    </div>
                </div>

                @if($tagihan->keterangan)
                    <div class="mt-3 p-2.5 bg-slate-50 rounded-lg text-xs text-slate-600 border border-slate-200">
                        <strong>Catatan:</strong> {{ $tagihan->keterangan }}
                    </div>
                @endif
            </div>
        </div>

        @if(auth()->user()->isBendahara() && !$tagihan->isLunas())
        <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
            <button type="button" onclick="document.getElementById('modal-keringanan').classList.remove('hidden')"
                class="text-xs text-amber-700 hover:text-amber-800 font-medium underline">
                Beri Pembebasan / Keringanan Iuran (FR-23)
            </button>
        </div>

        <!-- Modal Keringanan Tagihan -->
        <div id="modal-keringanan" class="hidden fixed inset-0 bg-slate-900/40 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-lg border border-slate-200">
                <h3 class="font-bold text-slate-900 text-sm mb-1">Keringanan / Pembebasan Iuran</h3>
                <p class="text-xs text-slate-500 mb-3">Ubah nominal tagihan untuk warga tertentu disertai alasan resmi.</p>
                <form action="{{ route('tagihan.keringanan', $tagihan) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="jumlah_baru" class="block text-xs font-medium text-slate-700 mb-1">Nominal Baru (Isi 0 untuk Bebas Iuran)</label>
                        <input type="number" id="jumlah_baru" name="jumlah_baru" min="0" value="{{ $tagihan->jumlah }}" required
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                    </div>
                    <div class="mb-4">
                        <label for="alasan" class="block text-xs font-medium text-slate-700 mb-1">Alasan Keringanan</label>
                        <input type="text" id="alasan" name="alasan" required placeholder="Contoh: Warga kurang mampu / lansia"
                            class="w-full text-xs px-3 py-2 border border-slate-300 rounded-lg">
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="document.getElementById('modal-keringanan').classList.add('hidden')"
                            class="text-xs px-3 py-1.5 bg-slate-100 text-slate-700 rounded font-medium">Batal</button>
                        <button type="submit" class="text-xs px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded font-medium">Simpan Keringanan</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Riwayat Pembayaran Tagihan Ini -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h2 class="font-bold text-slate-900">Riwayat Pembayaran Tagihan Periode Ini</h2>
            <p class="text-xs text-slate-500">Mencatat cicilan atau pembayaran lunas beserta bukti verifikasi</p>
        </div>

        @if($tagihan->pembayaran->isEmpty())
            <div class="p-8 text-center text-sm text-slate-500">
                Belum ada transaksi pembayaran yang dicatat untuk tagihan ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Metode</th>
                            <th class="px-5 py-3 font-semibold">Nominal</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Verifikator</th>
                            <th class="px-5 py-3 font-semibold text-right">Kuitansi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($tagihan->pembayaran as $pembayaran)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3 text-slate-600">{{ $pembayaran->tanggal->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3 normal-case text-xs font-semibold text-slate-700">{{ $pembayaran->metode }}</td>
                            <td class="px-5 py-3 font-bold text-slate-900">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                @if($pembayaran->status === 'dikonfirmasi')
                                    <span class="px-2 py-0.5 rounded text-xs bg-emerald-100 text-emerald-800 font-medium">Dikonfirmasi</span>
                                @elseif($pembayaran->status === 'menunggu')
                                    <span class="px-2 py-0.5 rounded text-xs bg-amber-100 text-amber-800 font-medium">Menunggu Verifikasi</span>
                                @else
                                    <span class="px-2 py-0.5 rounded text-xs bg-rose-100 text-rose-800 font-medium" title="{{ $pembayaran->catatan_penolakan }}">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-600">
                                {{ $pembayaran->dikonfirmasiOleh->name ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-right">
                                @if($pembayaran->status === 'dikonfirmasi')
                                    <a href="{{ route('pembayaran.kuitansi', $pembayaran) }}" target="_blank"
                                        class="text-xs px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded font-semibold transition">
                                        Cetak Kuitansi PDF
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
