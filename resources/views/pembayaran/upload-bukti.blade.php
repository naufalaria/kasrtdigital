@extends('layouts.app', ['title' => 'Unggah Bukti Transfer'])

@section('content')
<div class="max-w-lg mx-auto my-4">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="flex items-center justify-between mb-5 pb-4 border-b border-slate-100">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Unggah Bukti Transfer</h1>
                <p class="text-xs text-slate-500 mt-1">Konfirmasi pembayaran iuran RT non-tunai</p>
            </div>
            <a href="{{ route('tagihan.saya') }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                &larr; Kembali
            </a>
        </div>

        <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-900 mb-5 space-y-1">
            <div class="flex justify-between">
                <span>Periode Tagihan:</span>
                <strong class="font-bold">{{ $tagihan->periode }}</strong>
            </div>
            <div class="flex justify-between">
                <span>Sisa Tagihan yang Harus Dibayar:</span>
                <strong class="font-bold text-sm text-emerald-950">Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</strong>
            </div>
        </div>

        <div class="p-3.5 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-600 mb-5">
            <strong>Petunjuk:</strong> Silakan lakukan transfer ke rekening bendahara RT di luar aplikasi. Setelah berhasil, foto atau tangkap layar (screenshot) struk transfer dan unggah melalui formulir di bawah ini.
        </div>

        <form action="{{ route('pembayaran.upload.store', $tagihan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-1">Nominal yang Ditransfer (Rp)</label>
                <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah', $tagihan->sisa) }}" min="1" max="{{ $tagihan->sisa }}" required
                    class="w-full text-sm px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 font-bold text-slate-900">
                <span class="text-xs text-slate-500 mt-1 block">Maksimal sebesar sisa tagihan: Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</span>
            </div>

            <div>
                <label for="bukti" class="block text-sm font-medium text-slate-700 mb-1">Foto / Screenshot Bukti Transfer</label>
                <input type="file" id="bukti" name="bukti" accept="image/jpeg,image/png,image/jpg" required
                    class="w-full text-xs px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800">
                <span class="text-xs text-slate-400 mt-1 block">Format: JPG, JPEG, PNG (Maksimal 3 MB)</span>
            </div>

            <div class="pt-4 flex justify-end space-x-3">
                <a href="{{ route('tagihan.saya') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs font-medium transition">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-medium shadow-xs transition">
                    Kirim Bukti Transfer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
