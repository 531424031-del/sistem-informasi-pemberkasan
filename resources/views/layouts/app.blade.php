<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen font-sans">
    @php
        $navItems = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'layout-dashboard'],
            ['route' => 'projects.index', 'label' => 'Proyek', 'icon' => 'folder'],
        ];
        $currentUser = auth()->user();
    @endphp

    <div class="min-h-screen lg:flex">
        {{-- Sidebar --}}
        <aside id="sidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">
            <div class="flex h-16 items-center justify-between gap-2 border-b border-slate-100 px-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-600 text-white shadow-md shadow-indigo-600/30">
                        @icon('gantt', 18)
                    </span>
                    <span class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-tight text-slate-900">Kelola Pemberkasan</span>
                        <span class="block text-[11px] font-medium text-slate-400">Penjadwalan Proyek</span>
                    </span>
                </a>
                <button type="button" data-sidebar-close class="btn-icon text-slate-400 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
                    @icon('x', 18)
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">Menu</p>
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ request()->routeIs($item['route'].'*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        @icon($item['icon'], 18) {{ $item['label'] }}
                    </a>
                @endforeach

                <div class="pt-4">
                    <a href="{{ route('projects.create') }}" class="btn-primary w-full">
                        @icon('plus', 17) Proyek Baru
                    </a>
                </div>
            </nav>

            <div class="border-t border-slate-100 p-3">
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 px-3 py-2.5">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-indigo-100 text-sm font-extrabold text-indigo-700">
                        {{ strtoupper(mb_substr($currentUser->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $currentUser->name }}</p>
                        <p class="truncate text-[11px] text-slate-400">{{ $currentUser->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="btn-outline w-full">
                        @icon('log-out', 16) Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/40 backdrop-blur-sm lg:hidden"></div>

        {{-- Content --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200/70 bg-white/90 px-4 backdrop-blur lg:hidden">
                <button type="button" data-sidebar-open class="btn-icon text-slate-500 hover:bg-slate-100" aria-label="Buka menu">
                    @icon('menu', 20)
                </button>
                <span class="text-sm font-extrabold tracking-tight text-slate-900">Kelola Pemberkasan</span>
            </header>

            <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-10">
                @include('partials.flash')
                @yield('content')
            </main>

            <footer class="mx-auto w-full max-w-6xl px-4 pb-8 text-center text-xs text-slate-400 sm:px-6 lg:px-10">
                {{ config('app.name') }} &middot; Penjadwalan proyek berdasarkan materi Bab 4 (Gantt chart, diagram jaringan, jalur kritis).
            </footer>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            function open() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }

            function close() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            document.querySelectorAll('[data-sidebar-open]').forEach(function (button) {
                button.addEventListener('click', open);
            });

            document.querySelectorAll('[data-sidebar-close]').forEach(function (button) {
                button.addEventListener('click', close);
            });

            overlay.addEventListener('click', close);

            document.querySelectorAll('[data-dismiss]').forEach(function (button) {
                button.addEventListener('click', function () {
                    const flash = button.closest('[data-flash]');
                    if (flash) flash.remove();
                });
            });

            window.setTimeout(function () {
                document.querySelectorAll('[data-flash]').forEach(function (flash) {
                    flash.style.transition = 'opacity .4s ease';
                    flash.style.opacity = '0';
                    window.setTimeout(function () { flash.remove(); }, 400);
                });
            }, 6000);
        })();
    </script>

    @stack('scripts')
</body>
</html>
