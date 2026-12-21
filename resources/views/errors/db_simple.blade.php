<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-900 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sin conexión con la base de datos &bull; {{ config('institutional.name', 'Portal Institucional') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-full flex flex-col justify-between bg-gradient-to-br from-slate-950 via-[#0F172A] to-slate-900 font-sans antialiased text-slate-100 selection:bg-[#1E3A5F] selection:text-slate-950">

    <!-- Header Superior Oficial -->
    <header class="bg-[#0A101D] border-b border-slate-800 py-4 px-6 shadow-xl">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl">
                    🏛️
                </div>
                <div>
                    <h1 class="text-sm font-bold text-white tracking-wide uppercase">{{ config('institutional.name', 'Portal Institucional') }}</h1>
                    <p class="text-[11px] text-sky-300 font-semibold tracking-wider uppercase">Estado del Servicio &bull; Mantenimiento de Contingencia</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-950/80 text-rose-300 border border-rose-700/50">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span>Servicio No Disponible</span>
                </span>
            </div>
        </div>
    </header>

    <!-- Contenido Principal -->
    <main class="flex-1 max-w-xl mx-auto w-full px-4 py-12 flex flex-col justify-center">
        
        <!-- Tarjeta de Estado Simple -->
        <div class="bg-slate-900/90 border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl backdrop-blur relative overflow-hidden text-center">
            <!-- Glow decorativo superior -->
            <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-64 h-64 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Ícono de Estado -->
            <div class="w-20 h-20 mx-auto mb-6 rounded-3xl bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400 shadow-inner">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18" class="text-rose-500"/>
                </svg>
            </div>

            <!-- Título y Mensaje -->
            <h2 class="text-2xl font-bold text-white tracking-tight mb-3">
                Sin conexión a la base de datos
            </h2>
            <p class="text-slate-300 text-sm leading-relaxed mb-8 max-w-md mx-auto">
                El sistema no puede establecer comunicación con el servidor de datos en este momento. Por favor verifique que el servicio de base de datos se encuentre en ejecución o contacte al administrador de sistemas.
            </p>

            <!-- Acciones -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button type="button" onclick="window.location.reload()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-white hover:bg-slate-200 text-slate-950 font-bold rounded-xl text-sm transition cursor-pointer shadow-lg shadow-[#1E3A5F]/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span>Reintentar conexión</span>
                </button>
                <a href="{{ url('/') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold rounded-xl text-sm transition border border-slate-700">
                    <span>Volver al inicio</span>
                </a>
            </div>

            <!-- Código de estado discreto -->
            <div class="mt-8 pt-6 border-t border-slate-800/80 flex items-center justify-center text-xs text-slate-500">
                <span>Código de Estado: <strong class="text-slate-400 font-mono">HTTP 503</strong> &bull; Servicio temporalmente inaccesible</span>
            </div>
        </div>
    </main>

    <!-- Footer Institucional -->
    <footer class="bg-[#0A101D] border-t border-slate-800/80 py-4 px-6 text-center text-xs text-slate-400">
        <p class="font-semibold text-slate-300">{{ config('institutional.name', 'Portal Institucional') }}</p>
        <p class="text-[11px] text-slate-400 mt-0.5">Todos los derechos reservados &copy; {{ date('Y') }}</p>
    </footer>

</body>
</html>
