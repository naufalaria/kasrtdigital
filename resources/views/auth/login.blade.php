@extends('layouts.app', ['title' => 'Masuk Sistem Kas RT'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200">
        <div class="text-center mb-6">
            <div class="inline-flex w-12 h-12 bg-emerald-100 text-emerald-800 rounded-xl items-center justify-center font-bold text-xl mb-3">
                RT
            </div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Masuk ke Sistem</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Pencatatan Kas & Iuran Warga Digital</p>
        </div>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required autofocus
                    placeholder="Contoh: 081234567890"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white text-sm">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-lg text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white text-sm">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center space-x-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white font-medium rounded-lg shadow-sm transition text-sm">
                Masuk
            </button>
        </form>
    </div>
</div>
@endsection
