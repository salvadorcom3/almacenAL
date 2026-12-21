@extends('layouts.app')

@section('title', 'Panel de Control')
@section('header_title', 'Panel de Control')

@section('content')
<div class="space-y-6">
    <x-ribbon-panel title="Panel de Control" subtitle="Imagen institucional, Directorio Activo, correo saliente, diagnóstico y mantenimiento del sistema.">
        <x-slot name="icon"><x-ui.icon name="cog" class="w-6 h-6 text-slate-200" /></x-slot>
    </x-ribbon-panel>

    <div class="flex gap-2 border-b border-slate-200">
        @foreach(['diagnostics' => 'Diagnóstico', 'mail' => 'Servidor de correo', 'imagenes' => 'Imagen institucional'] + (class_exists(\App\Services\LdapAuthService::class) ? ['ldap' => 'Directorio Activo'] : []) as $key => $label)
            <a href="{{ route('settings.index', ['tab' => $key]) }}" class="px-4 py-2.5 text-sm font-semibold -mb-px border-b-2 transition {{ $tab === $key ? 'border-[#0F2744] text-[#0F2744]' : 'border-transparent text-slate-500 hover:text-slate-800' }}">{{ $label }}</a>
        @endforeach
    </div>

    @if($tab === 'imagenes')
        @include('settings._imagenes')
    @elseif($tab === 'ldap')
        @include('settings._ldap')
    @elseif($tab === 'mail')
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <x-ui.card class="xl:col-span-2">
                <h3 class="text-base font-bold text-slate-900 mb-1">Servidor y credenciales SMTP</h3>
                <p class="text-xs text-slate-500 mb-5">Se usan para comunicados, notificaciones y cualquier correo enviado con SafeMail.</p>
                <form action="{{ route('settings.mail.update') }}" method="POST" autocomplete="off" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf @method('PUT')
                    <div>
                        <label class="label block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Driver</label>
                        <select name="mail_mailer" class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-2xl text-sm">
                            <option value="smtp" @selected(old('mail_mailer', $setting->mail_mailer) === 'smtp')>SMTP</option>
                            <option value="log" @selected(old('mail_mailer', $setting->mail_mailer) === 'log')>Log (no envía, solo registra)</option>
                        </select>
                    </div>
                    <x-ui.field name="mail_host" label="Servidor (host)" :value="old('mail_host', $setting->mail_host)" required />
                    <x-ui.field name="mail_port" label="Puerto" type="number" :value="old('mail_port', $setting->mail_port)" required />
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Cifrado</label>
                        <select name="mail_encryption" class="w-full px-4 py-3 bg-slate-50 border border-slate-300 rounded-2xl text-sm">
                            @foreach(['tls' => 'TLS (587)', 'ssl' => 'SSL (465)', 'none' => 'Ninguno (25)'] as $v => $l)
                                <option value="{{ $v }}" @selected(old('mail_encryption', $setting->mail_encryption ?: 'none') === $v)>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <x-ui.field name="mail_username" label="Usuario" :value="old('mail_username', $setting->mail_username)" autocomplete="off" data-lpignore="true" />
                    <x-ui.field name="mail_password" label="Contraseña" type="password" autocomplete="new-password" placeholder="•••••••• (vacío = conservar)" />
                    <x-ui.field name="mail_from_address" label="Remitente (correo)" type="email" :value="old('mail_from_address', $setting->mail_from_address)" />
                    <x-ui.field name="mail_from_name" label="Remitente (nombre)" :value="old('mail_from_name', $setting->mail_from_name)" />
                    <div class="sm:col-span-2 flex justify-end pt-2">
                        <x-ui.button icon="check">Guardar cambios</x-ui.button>
                    </div>
                </form>
            </x-ui.card>

            <x-ui.card>
                <h3 class="text-base font-bold text-slate-900 mb-1">Probar conexión</h3>
                <p class="text-xs text-slate-500 mb-4">Contactará a <strong>{{ $setting->mail_host }}:{{ $setting->mail_port }}</strong> y enviará un reporte técnico.</p>
                <form action="{{ route('settings.mail.test') }}" method="POST" class="space-y-3">
                    @csrf
                    <x-ui.field name="test_email" label="Correo de destino" type="email" :value="old('test_email', auth()->user()->email)" required />
                    <x-ui.button variant="secondary" class="w-full" icon="mail">Enviar correo de prueba</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <x-ui.card>
                <h3 class="text-base font-bold text-slate-900 mb-4">Entorno</h3>
                <dl class="space-y-2 text-sm">
                    @foreach(['Sistema' => config('institutional.name'), 'Entorno' => $stats['environment'], 'PHP' => $stats['php_version'], 'Laravel' => $stats['laravel_version'], 'Base de datos' => $stats['db_driver'], 'Usuarios' => number_format($stats['users']), 'Registros de bitácora' => number_format($stats['logs'])] as $k => $v)
                        <div class="flex justify-between border-b border-slate-100 pb-2"><dt class="text-slate-500">{{ $k }}</dt><dd class="font-bold text-slate-900">{{ $v }}</dd></div>
                    @endforeach
                </dl>
            </x-ui.card>
            <x-ui.card>
                <h3 class="text-base font-bold text-slate-900 mb-1">Mantenimiento</h3>
                <p class="text-xs text-slate-500 mb-4">Limpia caché de aplicación, configuración y vistas compiladas. Úsalo tras cambiar el .env o desplegar.</p>
                <form action="{{ route('settings.clear-cache') }}" method="POST" data-preloader="true" data-preloader-title="Limpiando caché..." data-preloader-msg="Optimizando el sistema">
                    @csrf
                    <x-ui.button variant="secondary" icon="cog">Limpiar caché y optimizar</x-ui.button>
                </form>
            </x-ui.card>
        </div>
    @endif
</div>
@endsection
