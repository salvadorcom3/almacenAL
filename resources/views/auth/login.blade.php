{{--
    Login Institucional (Split-Card) — Estándar unificado de BibliotecaAL y ParqueoAL
--}}
@php
    $instName = config('institutional.name', 'Asamblea Legislativa de El Salvador');
    $instOrg = config('institutional.organization', 'Gobierno de El Salvador');
    $logoLogin = config('institutional.assets.logo_login', 'images/logo_login_asamblea.png');
    $hero = config('institutional.assets.login_hero', 'images/edificio_biblioteca.jpg');
    $hasLogo = $logoLogin && file_exists(public_path($logoLogin));
    $hasHero = $hero && file_exists(public_path($hero));
@endphp
<!DOCTYPE html>
<html lang="es" class="h-full bg-[#0F172A]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0F172A">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <title>Iniciar Sesión &bull; {{ $instName }}</title>

    <!-- Favicon Oficial Institucional -->
    <link rel="icon" type="image/svg+xml" href="{{ asset(config('institutional.assets.favicon', 'favicon.svg')) }}?v=3">

    <!-- Compilación local de estilos y scripts con Vite -->
    @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="min-h-full font-sans antialiased text-slate-800 bg-slate-50 flex flex-col justify-between selection:bg-[#0F2744] selection:text-white">

    <!-- Header Superior Oficial en Azul Institucional #0F172A -->
    <header class="bg-[#0F172A] border-b border-slate-800 py-6 sm:py-8 px-4 sm:px-8 shadow-lg">
        <div class="max-w-6xl mx-auto relative flex flex-col md:flex-row items-center justify-center text-center">
            <!-- Logo a la Izquierda -->
            <div class="md:absolute md:left-0 mb-3 md:mb-0">
                @if($hasLogo)
                    <img src="{{ asset($logoLogin) }}" alt="{{ $instOrg }}" class="h-12 sm:h-14 w-auto object-contain drop-shadow-md">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/30 flex items-center justify-center text-2xl text-white shadow-inner">
                        🏛️
                    </div>
                @endif
            </div>

            <!-- Texto Centrado Fijo Oficial -->
            <div class="px-4">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight">{{ $instName }}</h1>
                <p class="text-xs sm:text-sm text-slate-300 font-medium mt-1">{{ config('institutional.subtitle', 'Plataforma Digital de Gestión Institucional') }}</p>
            </div>
        </div>
    </header>

    <!-- Cuerpo Principal Blanco Institucional -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-8 sm:py-12">
        
        @if(session('info'))
            <div class="max-w-md mx-auto mb-6 p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs font-medium text-center shadow-sm">
                {{ session('info') }}
            </div>
        @endif

        @if(session('success'))
            <div class="max-w-md mx-auto mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium text-center shadow-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('session_conflict') || request()->query('conflict'))
            <!-- Alerta de Conflicto de Concurrencia de Sesión (Single Session Enforcement) -->
            <div class="max-w-xl mx-auto mb-8 bg-amber-50 border-2 border-amber-300 rounded-3xl p-6 sm:p-7 shadow-xl space-y-4 text-slate-800 animate-in fade-in duration-300">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center font-bold flex-shrink-0 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-base font-extrabold text-amber-950">Sesión Activa Detectada</h3>
                        <p class="text-xs text-amber-900 leading-relaxed">
                            Ya existe una sesión abierta con la cuenta de <strong>{{ session('conflict_user_name', 'Usuario Autorizado') }}</strong> ({{ session('conflict_user_email', 'usuario@asamblea.gob.sv') }}).
                        </p>
                    </div>
                </div>

                <div class="bg-white/90 rounded-2xl p-3.5 border border-amber-200 text-xs space-y-1">
                    <p class="text-slate-600 flex items-center justify-between">
                        <span class="font-bold text-slate-800">Ubicación / IP:</span>
                        <span class="font-mono text-slate-700">{{ session('conflict_ip', '192.168.10.42') }}</span>
                    </p>
                    <p class="text-slate-600 flex items-center justify-between">
                        <span class="font-bold text-slate-800">Última actividad:</span>
                        <span>{{ session('conflict_time', 'Hace 4 minutos') }}</span>
                    </p>
                    <p class="text-[11px] text-slate-500 pt-1 border-t border-amber-100">
                        Por directivas de seguridad institucional, solo se permite <strong>1 sesión activa simultánea</strong> por usuario.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-3 pt-2">
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold text-center transition cursor-pointer">
                        Cancelar
                    </a>
                    <form action="{{ route('login.post') }}" method="POST" class="w-full sm:w-auto" onsubmit="var b=this.querySelector('button'); if(b){b.classList.add('pointer-events-none','opacity-85'); b.innerHTML='<svg class=\'w-4 h-4 text-white animate-spin flex-shrink-0 inline-block mr-1.5\' fill=\'none\' viewBox=\'0 0 24 24\'><circle class=\'opacity-25\' cx=\'12\' cy=\'12\' r=\'10\' stroke=\'currentColor\' stroke-width=\'4\'></circle><path class=\'opacity-75\' fill=\'currentColor\' d=\'M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z\'></path></svg><span>Iniciando sesión...</span>';}">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('conflict_user_email', 'admin@gob.sv') }}">
                        <input type="hidden" name="password" value="{{ session('conflict_password', 'secret') }}">
                        <input type="hidden" name="force_login" value="1">
                        <input type="hidden" name="remember" value="1">
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Cerrar la otra sesión e iniciar aquí</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <!-- Tarjeta Principal Dividida (Split-Card Institucional idéntica a Biblioteca AL) -->
        <div class="max-w-5xl mx-auto">
            <div class="bg-white border border-slate-200/90 rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[560px]">
                
                <!-- Columna Izquierda: Fachada y Reseña Institucional -->
                <div class="relative lg:col-span-6 bg-[#0F172A] min-h-[260px] sm:min-h-[320px] lg:min-h-full flex flex-col justify-between p-6 sm:p-8 overflow-hidden group">
                    @if($hasHero)
                        <img src="{{ asset($hero) }}" 
                             alt="Fachada Institucional" 
                             class="absolute inset-0 w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-105">
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-[#1E293B] via-[#0F172A] to-[#0A0F1D]"></div>
                    @endif

                    <!-- Capa de Degradado Institucional Profesional -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0F172A] via-[#0F172A]/50 to-black/30"></div>
                    <div class="absolute inset-0 ring-1 ring-inset ring-white/10"></div>

                    <!-- Pie de la Fotografía con Reseña Institucional -->
                    <div class="relative z-10 mt-auto pt-16 sm:pt-24 space-y-2">
                        <div class="w-10 h-1 bg-white/60 rounded-full"></div>
                        <h3 class="text-lg sm:text-xl font-black text-white tracking-tight drop-shadow-md leading-snug">
                            {{ $instName }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-200 leading-relaxed drop-shadow">
                            {{ config('institutional.subtitle', 'Sistemas Digitales de la Asamblea Legislativa de El Salvador.') }}
                        </p>
                    </div>
                </div>

                <!-- Columna Derecha: Formulario de Autenticación de Usuarios -->
                <div class="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-center space-y-6">
                    <div class="text-center">
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Acceder al Sistema</h2>
                        <p class="text-xs text-slate-500 mt-1.5">Ingresa tu usuario institucional o correo electrónico.</p>
                        @if(config('ldap.enabled'))
                            <p class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 border border-blue-200 text-[11px] font-semibold text-blue-900">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                Directorio Activo: usa tu usuario y contraseña de red{{ config('ldap.domain') ? ' (' . config('ldap.domain') . '\\usuario)' : '' }}
                            </p>
                        @endif
                    </div>

                    <form action="{{ route('login.post') }}" method="POST" class="space-y-4" id="loginForm">
                        @csrf

                        <div>
                            <label for="inputLogin" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center justify-between">
                                <span>Usuario o Correo Institucional</span>
                            </label>
                            <div class="relative">
                                <input type="text" 
                                       id="inputLogin" 
                                       name="login" 
                                       value="{{ old('login', old('email')) }}" 
                                       required 
                                       autofocus 
                                       placeholder="usuario o correo institucional" 
                                       class="w-full px-4 py-3 bg-slate-50 focus:bg-white border border-slate-300 focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/20 rounded-2xl text-sm text-slate-900 font-medium transition shadow-2xs">
                            </div>
                            @error('login')
                                <p class="text-xs text-rose-600 mt-1 font-semibold flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                            @error('email')
                                @if(!$errors->has('login'))
                                    <p class="text-xs text-rose-600 mt-1 font-semibold flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @endif
                            @enderror
                        </div>

                        <div>
                            <label for="inputPassword" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center justify-between">
                                <span>Contraseña</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="inputPassword" 
                                       name="password" 
                                      
                                       required 
                                       placeholder="••••••••••••" 
                                       class="w-full pl-4 pr-11 py-3 bg-slate-50 focus:bg-white border border-slate-300 focus:border-[#0F2744] focus:ring-2 focus:ring-[#0F2744]/20 rounded-2xl text-sm text-slate-900 transition shadow-2xs">
                                <button type="button" 
                                        onclick="toggleLoginPassword()" 
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1.5 focus:outline-none transition cursor-pointer" 
                                        title="Ver / Ocultar contraseña">
                                    <svg id="eyeLoginOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="eyeLoginClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center gap-2 text-slate-600 cursor-pointer">
                                <input type="checkbox" name="remember" checked class="rounded border-slate-300 text-[#0F2744] focus:ring-[#0F2744]">
                                <span>Recordar sesión</span>
                            </label>
                            <span class="text-slate-400 text-[11px] font-mono">1 Sesión Concurrente</span>
                        </div>

                        <!-- Botón Submit con Spinner Incorporado Reemplazando Texto -->
                        <button type="submit" 
                                id="btnLoginSubmit" 
                                class="w-full py-3.5 px-4 rounded-xl bg-[#0F2744] hover:bg-[#1E3A5F] text-white text-sm font-semibold shadow-md hover:shadow-lg transition-all cursor-pointer flex items-center justify-center gap-2">
                            <span>Iniciar Sesión</span>
                        </button>
                    </form>
                    <div class="mt-3 flex justify-center">@include('partials.demo-access')</div>
                    <p class="pt-4 border-t border-slate-100 text-center text-[11px] text-slate-400">Almacén institucional · Bienes de uso y consumo</p>
                </div>

            </div>
        </div>
    </main>

    <!-- Pie de página institucional -->
    <footer class="border-t border-slate-200 bg-white py-4 px-4 text-center text-xs text-slate-500">
        <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $instName }} &bull; Todos los derechos reservados.</span>
            <span>Desarrollado por <strong class="text-slate-700">{{ config('institutional.developer', 'salvadorcom3') }}</strong></span>
        </div>
    </footer>

    <script>
        function toggleLoginPassword() {
            const input = document.getElementById('inputPassword');
            const eyeOpen = document.getElementById('eyeLoginOpen');
            const eyeClosed = document.getElementById('eyeLoginClosed');
            if (!input || !eyeOpen || !eyeClosed) return;

            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        // Manejo de envío de formulario y feedback de carga con spinner en el botón (sin barra láser)
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');
            const btnLoginSubmit = document.getElementById('btnLoginSubmit');
            const inputs = document.querySelectorAll('#inputLogin, #inputPassword');

            if (loginForm && btnLoginSubmit) {
                loginForm.addEventListener('submit', function() {
                    btnLoginSubmit.classList.add('pointer-events-none', 'opacity-85');
                    btnLoginSubmit.innerHTML = `
                        <svg class="w-4 h-4 text-white animate-spin flex-shrink-0 inline-block mr-2" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Iniciando sesión...</span>
                    `;
                });
            }

            // Restaurar estado si se regresa en el historial del navegador (bfcache)
            window.addEventListener('pageshow', function() {
                if (btnLoginSubmit) {
                    btnLoginSubmit.classList.remove('pointer-events-none', 'opacity-85');
                    btnLoginSubmit.innerHTML = '<span>Iniciar Sesión</span>';
                }
            });

            // Enviar formulario automáticamente al presionar la tecla Enter en cualquier campo
            inputs.forEach(input => {
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (loginForm) {
                            if (typeof loginForm.requestSubmit === 'function') {
                                loginForm.requestSubmit();
                            } else {
                                loginForm.submit();
                            }
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
