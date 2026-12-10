@extends('layouts.app', ['title' => 'Tagihan Iuran Saya'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Tagihan Iuran Saya</h1>
            <p class="text-sm text-slate-500">Daftar riwayat dan tagihan iuran aktif keluarga Anda</p>
        </div>
    </div>

    @if(!$warga)
        <div class="bg-amber-50 border border-amber-200 text-amber-900 p-5 rounded-xl text-sm">
            Akun Anda belum ditautkan ke data warga. Silakan hubungi pengurus RT.
        </div>
    @else
        @php
            $tagihanMenungguSaya = $tagihanList->filter(fn($t) => !$t->isLunas());
        @endphp

        @if($tagihanMenungguSaya->isNotEmpty())
            <!-- Pemberitahuan Tagihan Masuk -->
            <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 sm:p-5 text-amber-950 flex items-start gap-3">
                <div class="p-2 rounded-lg bg-amber-200/80 text-amber-900 shrink-0 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-bold text-base text-amber-950">Pemberitahuan Tagihan Masuk</h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-amber-200 text-amber-900">
                            {{ $tagihanMenungguSaya->count() }} Belum Lunas
                        </span>
                    </div>
                    <p class="text-sm text-amber-900 mt-1">
                        Total sisa tagihan Anda adalah <strong>Rp {{ number_format($tagihanMenungguSaya->sum('sisa'), 0, ',', '.') }}</strong>. Silakan klik tombol "Upload Bukti" pada baris tagihan untuk mengunggah bukti pembayaran Anda.
                    </p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Periode</th>
                            <th class="px-5 py-3 font-semibold">Jatuh Tempo</th>
                            <th class="px-5 py-3 font-semibold">Total Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Terbayar</th>
                            <th class="px-5 py-3 font-semibold">Sisa Tagihan</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($tagihanList as $tagihan)
                        <tr class="hover:bg-slate-50/70 transition {{ !$tagihan->isLunas() ? 'bg-amber-50/20' : '' }}">
                            <td class="px-5 py-3.5 font-bold text-slate-900">
                                <div class="inline-flex items-center gap-2">
                                    <span>{{ $tagihan->periode }}</span>
                                    @if(!$tagihan->isLunas())
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-100 text-amber-900 border border-amber-200">
                                            Tagihan Masuk
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-600 text-xs">{{ $tagihan->jatuh_tempo->format('d/m/Y') }}</td>
                            <td class="px-5 py-3.5 font-medium">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-emerald-700">Rp {{ number_format($tagihan->terbayar, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 font-bold text-slate-900">Rp {{ number_format($tagihan->sisa, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $tagihan->badge_class }}">
                                    {{ $tagihan->status_label }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-2">
                                <a href="{{ route('tagihan.show', $tagihan) }}" class="text-xs text-slate-600 hover:text-slate-900 font-medium">
                                    Detail
                                </a>
                                @if(!$tagihan->isLunas())
                                    <a href="{{ route('pembayaran.upload.form', $tagihan) }}" class="inline-block text-xs bg-emerald-600 hover:bg-emerald-700 text-white font-medium px-3 py-1 rounded shadow-xs transition">
                                        Upload Bukti
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                                Belum ada tagihan iuran yang tercatat untuk akun Anda.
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
    @endif
</div>
@endsection
