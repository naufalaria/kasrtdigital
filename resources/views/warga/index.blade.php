@extends('layouts.app', ['title' => 'Manajemen Data Warga'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Data Warga (Kepala Keluarga)</h1>
            <p class="text-sm text-slate-500">Kelola master data warga RT dan akun akses aplikasi</p>
        </div>
        <a href="{{ route('warga.create') }}" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg font-medium text-xs shadow-xs transition inline-flex items-center space-x-1.5 self-start sm:self-auto">
            <span>+ Tambah Warga Baru</span>
        </a>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <form method="GET" action="{{ route('warga.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kepala keluarga, no. HP, atau alamat..."
                    class="w-full text-xs px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div class="sm:w-48">
                <select name="status" class="w-full text-xs px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Tidak Aktif (Pindah)</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-medium transition">
                    Filter
                </button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('warga.index') }}" class="px-3 py-2.5 bg-slate-100 text-slate-600 hover:bg-slate-200 rounded-lg text-xs font-medium transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Warga -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 text-xs normal-case border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Kepala Keluarga</th>
                        <th class="px-5 py-3 font-semibold">No. HP</th>
                        <th class="px-5 py-3 font-semibold">Alamat</th>
                        <th class="px-5 py-3 font-semibold text-center">Anggota</th>
                        <th class="px-5 py-3 font-semibold">Akun Login</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($wargaList as $warga)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $warga->nama_kk }}</td>
                        <td class="px-5 py-3.5 text-slate-700 tabular-nums text-xs">{{ $warga->no_hp }}</td>
                        <td class="px-5 py-3.5 text-slate-600 max-w-xs truncate">{{ $warga->alamat }}</td>
                        <td class="px-5 py-3.5 text-center font-medium">{{ $warga->jumlah_anggota }} Jiwa</td>
                        <td class="px-5 py-3.5">
                            @if($warga->user)
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-emerald-100 text-emerald-800 font-medium">
                                    Aktif ({{ $warga->user->no_hp }})
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-slate-100 text-slate-600 font-medium">
                                    Belum Ada Akun
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if($warga->aktif)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Pindah</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <div class="inline-flex items-center space-x-1.5">
                                <a href="{{ route('warga.edit', $warga) }}" class="text-xs px-2.5 py-1 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded font-medium transition">
                                    Edit
                                </a>

                                @if(!$warga->user)
                                    <form action="{{ route('warga.buat-akun', $warga) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Buat akun login portal warga untuk {{ $warga->nama_kk }}?')"
                                            class="text-xs px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 rounded font-medium transition">
                                            + Akun
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('warga.reset-password', $warga) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Reset password akun {{ $warga->nama_kk }}?')"
                                            class="text-xs px-2.5 py-1 bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 rounded font-medium transition" title="Reset Password">
                                            Reset
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('warga.toggle-status', $warga) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" onclick="return confirm('Ubah status aktif/pindah warga {{ $warga->nama_kk }}?')"
                                        class="text-xs px-2.5 py-1 {{ $warga->aktif ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' }} rounded font-medium transition">
                                        {{ $warga->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">
                            Tidak ada data warga yang cocok dengan kriteria pencarian.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($wargaList->hasPages())
        <div class="p-4 border-t border-slate-200">
            {{ $wargaList->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
