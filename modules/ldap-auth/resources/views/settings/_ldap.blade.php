{{-- Pestaña «Directorio Activo» del Panel de control (almacenAL) --}}
@php
    $ldapSvc = app(\App\Services\LdapAuthService::class);
    $alcanzable = config('ldap.enabled') && $ldapSvc->reachable();
    $filas = [
        'Estado' => config('ldap.enabled') ? 'Activado (LDAP_ENABLED=true)' : 'Desactivado (LDAP_ENABLED=false)',
        'Extensión PHP ldap' => extension_loaded('ldap') ? 'Instalada' : 'No instalada',
        'Servidor' => (config('ldap.host') ?: '—') . ':' . config('ldap.port'),
        'Dominio (NetBIOS)' => config('ldap.domain') ?: '—',
        'Base DN' => config('ldap.base_dn') ?: '—',
        'Dominio de correo' => config('ldap.email_domain') ?: '—',
        'Cuenta de servicio' => config('ldap.service_user') ? 'Configurada' : 'No configurada (opcional, para el buscador del alta)',
        'Copia local de contraseña' => config('ldap.cache_password') ? 'Sí, solo si el AD no responde' : 'No',
        'Alta automática' => config('ldap.auto_provision') ? 'Sí, como ' . config('institutional.roles.' . config('ldap.default_role'), config('ldap.default_role')) : 'No: la administración registra a cada usuario',
    ];
    $usuariosAd = \App\Models\User::where('auth_source', 'ldap')->count();
@endphp
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <x-ui.card class="xl:col-span-2">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-slate-900">Directorio Activo (LDAP)</h3>
                <p class="text-xs text-slate-500 mt-0.5">Los usuarios marcados como «Directorio Activo» entran con su usuario y clave de red. Los valores se cambian en el archivo <code class="font-mono">.env</code>.</p>
            </div>
            <x-ui.status :color="$alcanzable ? 'emerald' : (config('ldap.enabled') ? 'rose' : 'slate')">{{ $alcanzable ? 'Servidor en línea' : (config('ldap.enabled') ? 'Sin respuesta' : 'Desactivado') }}</x-ui.status>
        </div>
        <dl class="mt-4 divide-y divide-slate-100 border border-slate-200 rounded-xl">
            @foreach($filas as $k => $v)
                <div class="flex items-center justify-between gap-4 px-4 py-2.5 text-xs"><dt class="font-bold text-slate-500">{{ $k }}</dt><dd class="font-semibold text-slate-900 text-right font-mono">{{ $v }}</dd></div>
            @endforeach
            <div class="flex items-center justify-between gap-4 px-4 py-2.5 text-xs"><dt class="font-bold text-slate-500">Usuarios que entran con AD</dt><dd class="font-semibold text-slate-900">{{ $usuariosAd }}</dd></div>
        </dl>
        <form action="{{ route('settings.ldap.conexion') }}" method="POST" class="mt-4" data-preloader="true" data-preloader-title="Probando conexión..." data-preloader-msg="Contactando al Directorio Activo">
            @csrf
            <x-ui.button icon="refresh" variant="secondary">Probar conexión</x-ui.button>
        </form>
        @if($r = session('ldap_prueba'))
            <x-ui.alert :type="$r['success'] ? 'success' : 'error'" class="mt-3">{{ $r['message'] }}</x-ui.alert>
        @endif
    </x-ui.card>

    <x-ui.card>
        <h3 class="text-base font-bold text-slate-900">Probar una cuenta</h3>
        <p class="text-xs text-slate-500 mt-0.5 mb-4">Comprueba usuario y clave contra el Directorio Activo sin iniciar sesión. La clave no se guarda ni se registra.</p>
        <form action="{{ route('settings.ldap.usuario') }}" method="POST" class="space-y-3" autocomplete="off">
            @csrf
            <label class="block"><span class="{{ $lbl }}">Usuario de red</span><input name="usuario" value="{{ old('usuario') }}" required maxlength="120" placeholder="{{ 'usuario o usuario@' . (config('ldap.email_domain') ?: 'dominio') }}" class="{{ $inp }}"></label>
            <label class="block"><span class="{{ $lbl }}">Contraseña</span><input type="password" name="clave" required maxlength="200" autocomplete="new-password" class="{{ $inp }}"></label>
            <x-ui.button icon="key">Probar cuenta</x-ui.button>
        </form>
        @if($r = session('ldap_usuario'))
            <x-ui.alert :type="$r['success'] ? 'success' : 'error'" class="mt-3">{{ $r['message'] }}</x-ui.alert>
            @if($r['datos'])
                <dl class="mt-3 text-xs space-y-1">
                    @foreach(['name' => 'Nombre', 'username' => 'Usuario', 'email' => 'Correo', 'department' => 'Departamento', 'title' => 'Cargo'] as $k => $label)
                        <div class="flex justify-between gap-3"><dt class="text-slate-500">{{ $label }}</dt><dd class="font-semibold text-slate-900 text-right">{{ $r['datos'][$k] ?? '—' }}</dd></div>
                    @endforeach
                </dl>
                <p class="mt-3 text-[11px] font-semibold {{ $r['registrado'] ? 'text-emerald-700' : 'text-amber-700' }}">{{ $r['registrado'] ? 'En este sistema: ' . $r['registrado'] : 'No está registrado en este sistema: regístralo en el padrón con origen «Directorio Activo».' }}</p>
            @endif
        @endif
    </x-ui.card>
</div>
