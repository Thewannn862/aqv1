<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'MuktiAQ - Monitoring Kualitas Udara')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');
        :root{
            --primary-color:#00c49a;
            --secondary-color:#1a3a3a;
            --bg-color:#0d1117;
            --card-bg:#1a1a1a;
            --text-color:#e0e0e0;
            --danger-color:#dc3545;
            --border-radius:12px;
        }
        body {
            font-family:'Poppins',system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;
            background:var(--bg-color);
            color:var(--text-color);
        }
        .baik { color:#00ff00; }
        .sedang { color:#00c8ff; }
        .tidak-sehat { color:#ffcc00; }
        .buruk { color:#ff6600; }
        .sangat-buruk { color:#ff0000; }
    </style>
</head>
<body class="min-h-screen text-[13px]">
<header class="w-full bg-[var(--secondary-color)] shadow-sm sticky top-0 z-20">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-[12px] bg-[var(--primary-color)] flex items-center justify-center text-[var(--bg-color)] text-lg font-bold">
                AQ
            </div>
            <div>
                <div class="font-semibold text-white text-sm">MuktiAQ</div>
                <div class="text-[11px] text-slate-300">Monitoring kualitas udara Desa Muktiwari</div>
            </div>
        </div>
        <button id="hamburgerBtn" class="md:hidden inline-flex items-center justify-center p-2 rounded-[12px] border border-emerald-500/40 hover:bg-emerald-500/10 transition">
            <span class="sr-only">Menu</span>
            <div class="space-y-1.5">
                <span class="block w-6 h-0.5 bg-emerald-300"></span>
                <span class="block w-6 h-0.5 bg-emerald-300"></span>
                <span class="block w-6 h-0.5 bg-emerald-300"></span>
            </div>
        </button>
        <nav class="hidden md:flex items-center gap-3 text-[13px]">
            @auth
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-[12px] hover:bg-[var(--card-bg)] {{ request()->routeIs('dashboard') ? 'text-[var(--primary-color)] font-semibold bg-[var(--card-bg)]' : 'text-slate-200' }}">
                    🏠 <span>Dashboard</span>
                </a>
                <a href="{{ route('history') }}" class="flex items-center gap-2 px-3 py-1.5 rounded-[12px] hover:bg-[var(--card-bg)] {{ request()->routeIs('history') ? 'text-[var(--primary-color)] font-semibold bg-[var(--card-bg)]' : 'text-slate-200' }}">
                    📊 <span>History</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="ml-2">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-3 py-1.5 rounded-[12px] border border-red-500/60 text-[11px] text-red-300 hover:bg-red-500/10">
                        🚪 <span>Logout</span>
                    </button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-[12px] text-[13px] text-[var(--primary-color)] border border-emerald-500/60 hover:bg-[var(--card-bg)]">
                    Login
                </a>
            @endguest
        </nav>
    </div>
    <div id="mobileMenu" class="md:hidden hidden border-t border-slate-700 bg-[var(--secondary-color)]">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-col justify-between min-h-[160px]">
            <div class="flex flex-col gap-2 text-[13px]">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-[12px] hover:bg-[var(--card-bg)] {{ request()->routeIs('dashboard') ? 'text-[var(--primary-color)] font-semibold bg-[var(--card-bg)]' : 'text-slate-100' }}">
                        🏠 <span>Dashboard</span>
                    </a>
                    <a href="{{ route('history') }}" class="flex items-center gap-2 px-3 py-2 rounded-[12px] hover:bg-[var(--card-bg)] {{ request()->routeIs('history') ? 'text-[var(--primary-color)] font-semibold bg-[var(--card-bg)]' : 'text-slate-100' }}">
                        📊 <span>Riwayat</span>
                    </a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="flex items-center gap-2 px-3 py-2 rounded-[12px] hover:bg-[var(--card-bg)] text-slate-100">
                        🔑 <span>Login</span>
                    </a>
                    <a href="{{ route('register') }}" class="flex items-center gap-2 px-3 py-2 rounded-[12px] hover:bg-[var(--card-bg)] text-slate-100">
                        ✨ <span>Register</span>
                    </a>
                @endguest
            </div>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="mt-4 pt-2 border-t border-slate-700">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-between px-3 py-2 rounded-[12px] text-[13px] text-red-300 hover:bg-red-500/10">
                        <span class="flex items-center gap-2">
                            🚪 <span>Logout</span>
                        </span>
                        <span class="text-[10px] text-red-400">Keluar akun</span>
                    </button>
                </form>
            @endauth
        </div>
    </div>
</header>
<main class="max-w-6xl mx-auto px-4 py-6">
    @yield('content')
</main>
<script>
    const btn = document.getElementById('hamburgerBtn');
    const menu = document.getElementById('mobileMenu');
    if (btn && menu) {
        btn.addEventListener('click', function () {
            menu.classList.toggle('hidden');
        });
    }
</script>
@yield('scripts')
</body>
</html>
