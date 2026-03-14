@extends('layouts.app')

@section('title', 'Login - MuktiAQ')

@section('content')
<div class="max-w-md mx-auto mt-8">
    <div class="bg-[var(--card-bg)] border border-slate-700 rounded-[12px] p-6 shadow-md">
        <h1 class="text-base font-semibold text-slate-100 mb-1">Masuk</h1>
        <p class="text-[11px] text-slate-400 mb-4">
            Login untuk mengakses dashboard monitoring kualitas udara.
        </p>

        @if ($errors->any())
            <div class="mb-3 text-[12px] text-red-300 bg-red-500/10 border border-red-500/40 rounded-[12px] px-3 py-2">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="text-[11px] text-slate-300 mb-1 block">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full text-[13px] px-3 py-2 rounded-[12px] border border-slate-700 bg-[#0d1117] text-slate-100 focus:outline-none focus:border-[var(--primary-color)]"
                >
            </div>
            <div>
                <label class="text-[11px] text-slate-300 mb-1 block">Password</label>
                <input
                    type="password"
                    name="password"
                    required
                    class="w-full text-[13px] px-3 py-2 rounded-[12px] border border-slate-700 bg-[#0d1117] text-slate-100 focus:outline-none focus:border-[var(--primary-color)]"
                >
            </div>
            <div class="flex items-center justify-between text-[11px] text-slate-300">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-slate-600 bg-[#0d1117]">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('register') }}" class="text-[var(--primary-color)] hover:underline">
                    Buat akun
                </a>
            </div>
            <button
                type="submit"
                class="w-full mt-2 bg-[var(--primary-color)] hover:bg-emerald-400 text-[var(--bg-color)] text-[13px] font-semibold py-2.5 rounded-[12px] transition"
            >
                Login
            </button>
        </form>
    </div>
</div>
@endsection
