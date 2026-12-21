<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración de Base de Datos - Asistente Institucional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-full flex items-center justify-center p-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <!-- Cabecera Ribbon Institucional -->
        <div class="bg-[#0F172A] px-6 py-5 text-white border-b-[3px] border-[#1E3A5F]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-lg">
                    🗄️
                </div>
                <div>
                    <h1 class="text-base font-bold text-white">Conexión a Base de Datos</h1>
                    <p class="text-xs text-slate-300">Asistente de configuración de entorno (.env)</p>
                </div>
            </div>
        </div>

        <form action="{{ url('/setup-database') }}" method="POST" autocomplete="off" class="p-6 space-y-4">
            @csrf

            @if(session('error'))
                <div class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-center gap-2">
                    <span class="font-bold">⚠</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl flex items-center gap-2">
                    <span class="font-bold">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Servidor MySQL (Host) <span class="text-rose-500">*</span></label>
                <input type="text" name="db_host" value="{{ old('db_host', $currentConfig['host'] ?? '127.0.0.1') }}" required placeholder="127.0.0.1" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none transition">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Puerto <span class="text-rose-500">*</span></label>
                    <input type="number" name="db_port" value="{{ old('db_port', $currentConfig['port'] ?? '3306') }}" required min="1" max="65535" placeholder="3306" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Nombre Base de Datos <span class="text-rose-500">*</span></label>
                    <input type="text" name="db_database" value="{{ old('db_database', $currentConfig['database'] ?? 'sistema_db') }}" required placeholder="sistema_db" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none transition">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Usuario de BD</label>
                    <input type="text" name="db_username" value="{{ old('db_username', $currentConfig['username'] ?? 'root') }}" autocomplete="off" autocapitalize="none" spellcheck="false" data-lpignore="true" required placeholder="root" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none transition">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Contraseña de BD</label>
                    <input type="password" name="db_password" autocomplete="new-password" placeholder="••••••••" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:ring-2 focus:ring-slate-900 focus:bg-white outline-none transition">
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full px-5 py-3 bg-[#0F2744] hover:bg-[#1E3A5F] text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Guardar y Probar Conexión</span>
                </button>
            </div>
        </form>
    </div>
</body>
</html>
