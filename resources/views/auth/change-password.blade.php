@extends('layouts.app', ['title' => 'Ganti Password'])

@section('content')
<div class="max-w-md mx-auto my-6">
    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200">
        <h1 class="text-xl font-bold text-slate-900">Perbarui Password</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">Demi keamanan akun, silakan ubah password Anda secara berkala.</p>

        <form action="{{ route('password.change.update') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Minimal 6 karakter)</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Ulangi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-medium rounded-lg shadow-sm transition text-sm">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
