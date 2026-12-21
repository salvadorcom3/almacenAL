{{--
    Master Application Shell — Diseño Institucional (basado en ParqueoAL)
    Deep Slate #0F172A · Acento #1E3A5F · Botón #0F2744 · Inter
    Todo se parametriza desde config/institutional.php (nombre, logo, navegación, buscador).
    Secciones: title, header_title, content · Stacks: head, scripts · Slot extra: sidebar_navigation
    Desarrollado por: Mauricio Cardoza
--}}
@php
    $currentUser = auth()->user();
    $role = $currentUser->role ?? null;
    $isAdmin = $currentUser && method_exists($currentUser, 'isAdmin') ? $currentUser->isAdmin() : $role === 'admin';
    $instName = config('institutional.name', config('app.name', 'Sistema Institucional'));
    $instSub = config('institutional.subtitle');
    $instOrg = config('institutional.organization');
    $instEmoji = config('institutional.logo_emoji', '🏛️');
    $developer = config('institutional.developer', 'Mauricio Cardoza');
    $logo = config('institutional.assets.logo');
    $hasLogo = $logo && file_exists(public_path($logo));
    $searchRoute = config('institutional.search.route');
    $searchEnabled = $searchRoute && Route::has($searchRoute);
    $navItems = collect(config('institutional.nav', []))->filter(function ($item) use ($role, $isAdmin) {
        if (!empty($item['route']) && !Route::has($item['route'])) return false;
        if (!empty($item['roles']) && !$isAdmin && !in_array($role, $item['roles'])) return false;
        return true;
    })->values();
    $dashboardUrl = Route::has('dashboard') ? route('dashboard') : url('/');
@endphp
<!DOCTYPE html>
<html lang="es" class="h-full bg-[#0F172A]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ View::hasSection('title') ? trim(View::yieldContent('title')) . ' - ' . $instName : $instName }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset(config('institutional.assets.favicon', 'favicon.svg')) }}?v=3">
    @if(file_exists(public_path('favicon-32x32.png')))<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=3">@endif
    @if(file_exists(public_path('apple-touch-icon.png')))<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3">@endif

    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}">

    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="{{ asset('vendor/flatpickr/flatpickr.min.css') }}">
    <script src="{{ asset('vendor/flatpickr/flatpickr.min.js') }}"></script>
    <script src="{{ asset('vendor/flatpickr/l10n/es.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/kit-ui.css') }}?v={{ config('app.version') }}">
    <style>
        @media (min-width: 1024px) { #btnHamburgerMobile, #mobileSidebarBackdrop, .btn-close-mobile-sidebar { display: none !important; } }
        @media (max-width: 1023px) { #mobileSidebarBackdrop.active { opacity: 1 !important; pointer-events: auto !important; } }
    </style>
    @stack('head')
</head>

<body class="min-h-screen w-full flex flex-col antialiased text-slate-800 bg-[#0F172A]">
    <div id="mainLayoutWrapper" class="min-h-screen w-full flex flex-col lg:flex-row bg-[#0F172A]">

        <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-40 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"></div>

        <!-- SIDEBAR -->
        <aside id="mainSidebar" class="fixed lg:sticky top-0 inset-y-0 left-0 z-50 lg:z-30 w-72 lg:w-64 bg-[#0F172A] text-slate-100 flex flex-col flex-shrink-0 border-r border-slate-800 -translate-x-full lg:translate-x-0 transition-transform duration-300 h-full lg:h-screen lg:self-start overflow-y-auto shadow-2xl lg:shadow-none">
            <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-center relative text-center flex-shrink-0">
                <a href="{{ $dashboardUrl }}" class="inline-flex items-center justify-center hover:opacity-90 transition-opacity mx-auto">
                    @if($hasLogo)
                        <img src="{{ asset($logo) }}" alt="{{ $instOrg ?: $instName }}" class="h-16 lg:h-20 w-auto max-w-[185px] mx-auto object-contain">
                    @else
                        <span class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white/10 border border-white/20 flex items-center justify-center text-xl text-white">{{ $instEmoji }}</span>
                            <span class="text-left min-w-0">
                                <span class="block text-xs font-bold text-white uppercase tracking-wide leading-tight">{{ $instName }}</span>
                                @if($instSub)<span class="block text-[10px] text-slate-400 font-medium">{{ $instSub }}</span>@endif
                            </span>
                        </span>
                    @endif
                </a>
                <button type="button" onclick="toggleMobileSidebar(false)" class="btn-close-mobile-sidebar lg:hidden absolute right-3 top-1/2 -translate-y-1/2 p-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800 transition cursor-pointer" aria-label="Cerrar menú">
                    <x-ui.icon name="x" />
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm font-medium overflow-y-auto">
                @foreach($navItems as $item)
                    @php
                        $url = !empty($item['route']) ? route($item['route'], $item['params'] ?? []) : ($item['url'] ?? '#');
                        $active = !empty($item['active']) && request()->routeIs($item['active']);
                    @endphp
                    @if(!empty($item['section']) && !$loop->first)<div class="pt-2 border-t border-slate-800 my-2"></div>@endif
                    <a href="{{ $url }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition-colors {{ $active ? 'bg-slate-800 text-white border border-slate-700' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <x-ui.icon :name="$item['icon'] ?? 'home'" class="w-5 h-5 {{ $active ? 'text-white' : 'text-slate-400' }}" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                @yield('sidebar_navigation')
            </nav>

            <div class="p-3 border-t border-slate-800 text-xs text-slate-400 space-y-2 flex-shrink-0 mt-auto">
                <div class="flex items-center justify-center gap-1.5 text-center">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse flex-shrink-0"></span>
                    <span class="font-semibold text-slate-300 text-xs tracking-tight">{{ $instName }}</span>
                </div>
                @if(Route::has('logout') && $currentUser)
                <form action="{{ route('logout') }}" method="POST" data-preloader="true" data-preloader-title="Cerrando sesión..." data-preloader-msg="Finalizando sesión de forma segura...">
                    @csrf
                    <button type="submit" class="block w-full text-center py-1.5 px-2 rounded-lg bg-slate-800 hover:bg-rose-950/40 hover:text-rose-300 text-[11px] text-slate-300 font-medium transition cursor-pointer">Cerrar Sesión</button>
                </form>
                @endif
            </div>
        </aside>

        <!-- CONTENIDO -->
        <div id="mainContentArea" class="flex-1 flex flex-col min-w-0 w-full min-h-screen bg-slate-50">
            <div id="topbarSearchBackdrop" onclick="closeTopbarSearchResults()" class="hidden fixed inset-0 bg-slate-950/70 backdrop-blur-xs z-40 lg:hidden"></div>

            <header class="bg-[#0F172A] border-b border-slate-800 px-4 sm:px-6 py-3.5 flex items-center justify-between shadow-md sticky top-0 z-40 gap-3 sm:gap-4 text-slate-100">
                <div class="flex items-center gap-2 sm:gap-3 flex-1 min-w-0 mr-2 sm:mr-4">
                    <button type="button" id="btnHamburgerMobile" onclick="toggleMobileSidebar(true)" aria-label="Abrir menú lateral" class="lg:hidden p-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-800 transition -ml-1 flex-shrink-0 cursor-pointer">
                        <x-ui.icon name="menu" />
                    </button>

                    @if($searchEnabled)
                        <div class="flex-1 max-w-xs sm:max-w-md relative z-50" id="topbarSearchContainer">
                            <div class="relative flex items-center">
                                <x-ui.icon name="search" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" />
                                <input type="text" id="topbarGlobalSearchInput" autocomplete="off" placeholder="{{ config('institutional.search.placeholder') }}"
                                       class="w-full pl-10 pr-9 py-2 bg-slate-800 focus:bg-[#0b1120] text-slate-100 placeholder:text-slate-400 border border-slate-700/80 rounded-xl text-sm font-medium focus:outline-none focus:ring-2 focus:ring-slate-500 transition-all shadow-inner">
                                <div class="absolute right-2.5 flex items-center gap-1.5">
                                    <svg id="topbarSearchSpinner" class="hidden animate-spin h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                    <button type="button" id="topbarClearSearchBtn" onclick="clearTopbarSearch()" class="hidden text-slate-400 hover:text-white p-0.5 rounded-full transition cursor-pointer" title="Borrar búsqueda"><x-ui.icon name="x" class="w-3.5 h-3.5" /></button>
                                </div>
                            </div>
                            <div id="topbarSearchResultsDropdown" class="hidden animate-scale-up"><div id="topbarSearchResultsContent" class="divide-y divide-slate-100"></div></div>
                        </div>
                    @else
                        <h2 class="text-sm sm:text-base font-bold text-white truncate">@yield('header_title', $instName)</h2>
                    @endif
                </div>

                <div class="flex items-center gap-1.5 sm:gap-3 flex-shrink-0">
                    @yield('topbar_actions')
                    @php $quick = collect(config('institutional.quick_actions', []))->filter(fn ($q) => Route::has($q['route']) && (empty($q['roles']) || in_array($role, $q['roles']))); @endphp
                    @if($quick->isNotEmpty())
                        <details class="relative group" id="topOptionsDropdown">
                            <summary class="list-none [&::-webkit-details-marker]:hidden inline-flex items-center gap-1.5 px-3 py-2 min-h-[36px] bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold rounded-xl border border-slate-700 cursor-pointer">
                                <x-ui.icon name="plus" class="w-3.5 h-3.5" /><span class="hidden sm:inline">Opciones</span><x-ui.icon name="chevron-down" class="w-3.5 h-3.5 text-slate-400 group-open:rotate-180 transition-transform" />
                            </summary>
                            <div class="fixed sm:absolute left-2 right-2 sm:left-auto sm:right-0 top-16 sm:top-full mt-2 sm:w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 p-2 z-50 animate-scale-up text-slate-800 space-y-1">
                                @foreach($quick as $q)
                                    <a href="{{ route($q['route']) }}" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-100 transition">
                                        <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center flex-shrink-0 border border-slate-200"><x-ui.icon :name="$q['icon']" class="w-4 h-4" /></span>
                                        <span class="min-w-0"><span class="block text-xs font-bold text-slate-900">{{ $q['label'] }}</span><span class="block text-[11px] text-slate-500">{{ $q['hint'] ?? '' }}</span></span>
                                    </a>
                                @endforeach
                            </div>
                        </details>
                    @endif
                    @include('layouts.notification-center')

                    @if($currentUser)
                        <div class="h-6 w-px bg-slate-800 hidden sm:block"></div>
                        <div class="relative" id="topUserDropdownContainer">
                            <button type="button" onclick="toggleTopUserMenu(event)" class="flex items-center gap-2.5 p-1 -m-1 rounded-xl hover:bg-slate-800/80 transition text-left group cursor-pointer focus:outline-none" aria-haspopup="true">
                                <div class="w-9 h-9 rounded-xl bg-slate-800 border border-slate-700 text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-sm">
                                    {{ strtoupper(substr($currentUser->name ?? $currentUser->username ?? 'U', 0, 1)) }}
                                </div>
                                <div class="hidden sm:block text-left max-w-[180px]">
                                    <p class="text-xs font-bold text-slate-100 leading-tight truncate">{{ $currentUser->name ?? 'Usuario' }}</p>
                                    <span class="text-[10px] text-slate-400 leading-tight block truncate">{{ config('institutional.roles.' . $role, $role ?: 'Usuario') }}</span>
                                </div>
                                <x-ui.icon id="topUserChevron" name="chevron-down" class="w-3.5 h-3.5 text-slate-400 transition-transform duration-150 flex-shrink-0" />
                            </button>
                            <div id="topUserMenu" class="hidden absolute right-0 top-full mt-2 w-56 bg-white rounded-2xl shadow-2xl border border-slate-200 p-2 z-50 animate-scale-up text-slate-800" style="min-width:220px">
                                <div class="px-2.5 py-2 border-b border-slate-100 sm:hidden">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $currentUser->name ?? 'Usuario' }}</p>
                                    <p class="text-[10px] text-slate-500 font-mono truncate">{{ config('institutional.roles.' . $role, $role) }}</p>
                                </div>
                                @foreach($navItems->filter(fn($i) => ($i['icon'] ?? '') === 'cog' || str_starts_with($i['route'] ?? '', 'users.')) as $item)
                                    <a href="{{ route($item['route']) }}" class="w-full flex items-center gap-2.5 p-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition text-left">
                                        <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center border border-slate-200"><x-ui.icon :name="$item['icon']" class="w-4 h-4" /></span>
                                        <span class="truncate">{{ $item['label'] }}</span>
                                    </a>
                                @endforeach
                                @if(Route::has('logout'))
                                <div class="my-1 border-t border-slate-100"></div>
                                <form action="{{ route('logout') }}" method="POST" data-preloader="true" data-preloader-title="Cerrando sesión..." data-preloader-msg="Finalizando sesión de forma segura...">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 p-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer text-left">
                                        <span class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center border border-rose-200"><x-ui.icon name="logout" class="w-4 h-4" /></span>
                                        <span>Cerrar sesión</span>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <div class="flex-1 flex flex-col bg-slate-50 w-full min-h-0">
                <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                    @if(session('success'))<x-ui.alert type="success">{{ session('success') }}</x-ui.alert>@endif
                    @if(session('mail_error'))<x-ui.alert type="warning">{{ session('mail_error') }}</x-ui.alert>@endif
                    @if(session('error'))<x-ui.alert type="error">{{ session('error') }}</x-ui.alert>@endif
                    @if(isset($errors) && $errors->any())
                        <x-ui.alert type="error">
                            <strong class="block mb-1">Por favor revisa los siguientes errores:</strong>
                            <ul class="list-disc list-inside text-xs space-y-0.5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        </x-ui.alert>
                    @endif

                    @yield('content')
                </main>

                <footer class="mt-auto py-4 px-6 border-t border-slate-200 text-xs text-slate-500 font-medium bg-white w-full">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-2 max-w-7xl mx-auto">
                        <p>&copy; {{ date('Y') }} {{ $instOrg ?: $instName }} &bull; {{ $instName }}.</p>
                        <p class="font-medium text-slate-600">Desarrollado por: <span class="font-bold text-slate-800">{{ $developer }}</span></p>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileSidebar(open) {
            const sidebar = document.getElementById('mainSidebar');
            const backdrop = document.getElementById('mobileSidebarBackdrop');
            sidebar?.classList.toggle('is-open', open);
            sidebar?.classList.toggle('-translate-x-full', !open);
            backdrop?.classList.toggle('active', open);
            backdrop?.classList.toggle('opacity-0', !open);
            backdrop?.classList.toggle('pointer-events-none', !open);
            backdrop?.classList.toggle('opacity-100', open);
            document.body.classList.toggle('overflow-hidden', open);
        }
        window.addEventListener('resize', () => { if (window.innerWidth >= 1024) toggleMobileSidebar(false); });
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('#mainSidebar a').forEach(l => l.addEventListener('click', () => { if (window.innerWidth < 1024) toggleMobileSidebar(false); }));
        });

        function closeTopUserMenu() {
            document.getElementById('topUserMenu')?.classList.add('hidden');
            document.getElementById('topUserChevron')?.classList.remove('rotate-180');
        }
        function toggleTopUserMenu(e) {
            e?.stopPropagation();
            const menu = document.getElementById('topUserMenu');
            if (!menu) return;
            const open = menu.classList.contains('hidden');
            closeTopUserMenu();
            if (open) { menu.classList.remove('hidden'); document.getElementById('topUserChevron')?.classList.add('rotate-180'); }
        }
        document.addEventListener('click', e => {
            const u = document.getElementById('topUserDropdownContainer');
            if (u && !u.contains(e.target)) closeTopUserMenu();
            const s = document.getElementById('topbarSearchContainer');
            if (s && !s.contains(e.target)) closeTopbarSearchResults();
            const o = document.getElementById('topOptionsDropdown');
            if (o && !o.contains(e.target)) o.open = false;
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { toggleMobileSidebar(false); closeTopUserMenu(); closeTopbarSearchResults(); } });

        window.closeTopbarSearchResults ??= () => {};
        @if($searchEnabled)
        // Buscador global en vivo. El endpoint devuelve:
        // { query, total, groups: [ { title, url_all?, items: [ { url, title, subtitle?, badge?, image? } ] } ] }
        let topbarSearchTimer = null, topbarSearchAbort = null;
        const escHtml = t => String(t ?? '').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]));

        function openTopbarSearchResults() {
            document.getElementById('topbarSearchResultsDropdown')?.classList.remove('hidden');
            document.getElementById('topbarSearchBackdrop')?.classList.remove('hidden');
        }
        function closeTopbarSearchResults() {
            document.getElementById('topbarSearchResultsDropdown')?.classList.add('hidden');
            document.getElementById('topbarSearchBackdrop')?.classList.add('hidden');
        }
        function clearTopbarSearch() {
            const i = document.getElementById('topbarGlobalSearchInput');
            if (i) { i.value = ''; i.focus(); }
            document.getElementById('topbarClearSearchBtn')?.classList.add('hidden');
            closeTopbarSearchResults();
        }
        function renderTopbarSearchResults(data) {
            const c = document.getElementById('topbarSearchResultsContent');
            if (!data || !data.total) {
                c.innerHTML = `<div class="p-6 text-center"><p class="text-xs font-bold text-slate-700">Sin coincidencias para "${escHtml(data?.query)}"</p></div>`;
            } else {
                let html = `<div class="px-3.5 py-2 bg-slate-50 flex justify-between text-[11px] text-slate-500 font-semibold border-b border-slate-100"><span>Resultados en tiempo real</span><span class="font-bold text-slate-700">${data.total}</span></div>`;
                (data.groups || []).forEach(g => {
                    if (!g.items?.length) return;
                    html += `<div><div class="px-3.5 py-1.5 bg-slate-100/70 text-[10px] font-extrabold uppercase tracking-wider text-slate-500 flex justify-between"><span>${escHtml(g.title)} (${g.items.length})</span>${g.url_all ? `<a href="${escHtml(g.url_all)}" class="hover:underline lowercase">ver todos &rarr;</a>` : ''}</div>`;
                    g.items.forEach(it => {
                        html += `<a href="${escHtml(it.url)}" class="flex items-center justify-between p-3 hover:bg-slate-50 transition border-b border-slate-100 last:border-0 gap-3">
                            <div class="flex items-center gap-3 min-w-0">${it.image ? `<img src="${escHtml(it.image)}" class="w-9 h-9 rounded-full object-cover border border-slate-200">` : ''}
                            <div class="min-w-0"><h5 class="text-xs font-bold text-slate-900 truncate">${escHtml(it.title)}</h5>${it.subtitle ? `<p class="text-[11px] text-slate-500 truncate">${escHtml(it.subtitle)}</p>` : ''}</div></div>
                            ${it.badge ? `<span class="text-[10px] font-bold bg-slate-100 text-slate-700 px-2 py-0.5 rounded-full border border-slate-200 flex-shrink-0">${escHtml(it.badge)}</span>` : ''}</a>`;
                    });
                    html += `</div>`;
                });
                c.innerHTML = html;
            }
            openTopbarSearchResults();
        }
        document.addEventListener('DOMContentLoaded', () => {
            const input = document.getElementById('topbarGlobalSearchInput');
            const spinner = document.getElementById('topbarSearchSpinner');
            if (!input) return;
            input.addEventListener('input', function () {
                const q = this.value.trim();
                document.getElementById('topbarClearSearchBtn')?.classList.toggle('hidden', !q);
                if (q.length < 2) { closeTopbarSearchResults(); spinner?.classList.add('hidden'); return; }
                spinner?.classList.remove('hidden');
                clearTimeout(topbarSearchTimer);
                topbarSearchTimer = setTimeout(() => {
                    topbarSearchAbort?.abort();
                    topbarSearchAbort = new AbortController();
                    fetch(`{{ route($searchRoute) }}?q=${encodeURIComponent(q)}`, { signal: topbarSearchAbort.signal, headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(r => r.json()).then(d => { spinner?.classList.add('hidden'); renderTopbarSearchResults(d); })
                        .catch(err => { if (err.name !== 'AbortError') spinner?.classList.add('hidden'); });
                }, 250);
            });
        });
        @endif
    </script>
    <script src="{{ asset('js/kit-ui.js') }}?v={{ config('app.version') }}"></script>
    @stack('scripts')

    @include('partials.notification-engine')
    @include('components.preloader')
    @include('partials.preloader-overlay')
</body>
</html>
