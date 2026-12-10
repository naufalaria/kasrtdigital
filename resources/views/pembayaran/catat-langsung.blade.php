@extends('layouts.app', ['title' => 'Catat Pembayaran Kas'])

@section('content')
<div class="max-w-2xl mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-6 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Catat Pembayaran Langsung</h1>
                <p class="text-xs text-slate-500 mt-1">Pencatatan pembayaran tunai / penagihan keliling oleh Bendahara</p>
            </div>
            <a href="{{ route('tagihan.index') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Kembali
            </a>
        </div>

        <form action="{{ route('pembayaran.store-langsung') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="tagihan_id" class="block text-sm font-medium text-slate-700 mb-1">Pilih Tagihan Warga</label>
                <select id="tagihan_id" name="tagihan_id" required onchange="updateInfoTagihan(this)"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">-- Pilih Tagihan Warga yang Akan Dibayar --</option>
                    @foreach($daftarTagihan as $item)
                        <option value="{{ $item->id }}"
                            data-sisa="{{ $item->sisa }}"
                            data-warga="{{ $item->warga->nama_kk }}"
                            data-periode="{{ $item->periode }}"
                            {{ (old('tagihan_id') == $item->id || (isset($tagihanSelected) && $tagihanSelected->id == $item->id)) ? 'selected' : '' }}>
                            {{ $item->warga->nama_kk }} - Periode {{ $item->periode }} (Sisa: Rp {{ number_format($item->sisa, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="box-info" class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 space-y-1">
                <div>Warga: <strong id="info-warga">{{ $tagihanSelected->warga->nama_kk ?? '-' }}</strong></div>
                <div>Periode: <strong id="info-periode">{{ $tagihanSelected->periode ?? '-' }}</strong></div>
                <div>Sisa yang harus dibayar: <strong id="info-sisa" class="text-emerald-950 font-bold text-sm">Rp {{ isset($tagihanSelected) ? number_format($tagihanSelected->sisa, 0, ',', '.') : '-' }}</strong></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="metode" class="block text-sm font-medium text-slate-700 mb-1">Metode Penerimaan</label>
                    <select id="metode" name="metode" required
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="tunai" {{ old('metode') === 'tunai' ? 'selected' : '' }}>Tunai / Cash</option>
                        <option value="transfer" {{ old('metode') === 'transfer' ? 'selected' : '' }}>Transfer Rekening Bendahara</option>
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-1">Nominal Pembayaran (Rp)</label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $tagihanSelected->sisa ?? '') }}" min="1" required
                        placeholder="Contoh: 20000"
                        class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-slate-900">
                    <span class="text-xs text-slate-500 mt-1 block">Mendukung cicilan (pembayaran sebagian)</span>
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-slate-700 mb-1">Catatan Tambahan (Opsional)</label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}"
                    placeholder="Contoh: Diterima langsung saat ronda / penagihan keliling"
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('tagihan.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Simpan & Konfirmasi Masuk Kas
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function updateInfoTagihan(select) {
        const option = select.options[select.selectedIndex];
        if (option.value) {
            document.getElementById('info-warga').textContent = option.dataset.warga;
            document.getElementById('info-periode').textContent = option.dataset.periode;
            document.getElementById('info-sisa').textContent = 'Rp ' + Number(option.dataset.sisa).toLocaleString('id-ID');
            document.getElementById('jumlah').value = option.dataset.sisa;
        } else {
            document.getElementById('info-warga').textContent = '-';
            document.getElementById('info-periode').textContent = '-';
            document.getElementById('info-sisa').textContent = '-';
            document.getElementById('jumlah').value = '';
        }
    }
</script>
@endsection
