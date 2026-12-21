<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Prueba de Conexión SMTP - {{ config('institutional.name') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: 'Segoe UI', Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f1f5f9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <table width="100%" max-width="600" cellpadding="0" cellspacing="0" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1); border: 1px solid #e2e8f0;">
                    
                    <!-- Header Institucional -->
                    <tr>
                        <td style="background-color: #0F172A; padding: 22px 20px; border-bottom: 3px solid #1e3a5f;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="75" align="left" valign="middle" style="width: 75px;">
                                        <span style="display:block;width:56px;height:56px;line-height:56px;text-align:center;font-size:28px;background:#1e293b;border:2px solid #1e3a5f;border-radius:14px;">{{ config('institutional.logo_emoji') }}</span>
                                    </td>
                                    <td align="center" valign="middle" style="text-align: center; padding: 0 10px;">
                                        <h1 style="color: #ffffff; margin: 0; font-size: 18px; font-weight: 800; letter-spacing: 0.5px; line-height: 1.25; text-align: center;">
                                            {{ config('institutional.name') }}
                                        </h1>
                                        <p style="color: #94a3b8; margin: 4px 0 0 0; font-size: 13px; font-weight: 500; text-align: center;">
                                            Prueba de Conectividad y Diagnóstico SMTP
                                        </p>
                                    </td>
                                    <td width="80" align="right" valign="middle" style="width: 80px;">
                                        &nbsp;
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Contenido Principal -->
                    <tr>
                        <td style="padding: 25px 30px 15px 30px; text-align: center;">
                            
                            <!-- Banner de Estado Exitoso -->
                            <div style="background-color: #ecfdf5; border-left: 4px solid #059669; border-radius: 8px; padding: 15px 20px; margin-bottom: 20px; text-align: center;">
                                <h2 style="color: #065f46; margin: 0 0 5px 0; font-size: 16px; font-weight: bold; text-align: center;">
                                    🎉 ¡CONEXIÓN SMTP CONFIGURADA EXITOSAMENTE!
                                </h2>
                                <p style="color: #047857; margin: 0; font-size: 13px; text-align: center;">
                                    El servidor de correo institucional ha respondido y autenticado de forma correcta.
                                </p>
                            </div>

                            <p style="font-size: 14px; color: #334155; margin: 0 0 20px 0; text-align: left;">
                                Este es un correo de prueba generado desde el <strong>Panel de Control</strong> de {{ config('institutional.name') }} para verificar los parámetros de salida de correo.
                            </p>

                            <!-- Parámetros Verificados -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 20px; font-size: 13px;">
                                <tr>
                                    <td style="padding: 16px;">
                                        <h3 style="margin: 0 0 12px 0; font-size: 14px; color: #0f172a; font-weight: 800; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px; text-align: left;">
                                            ⚙️ Parámetros de Salida Verificados
                                        </h3>
                                        <table width="100%" cellpadding="4" cellspacing="0" style="font-size: 12px; color: #475569; text-align: left;">
                                            <tr>
                                                <td width="40%" style="font-weight: bold; color: #1e293b;">Servidor SMTP (Host):</td>
                                                <td style="font-family: monospace;">{{ $diagnostics['host'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #1e293b;">Puerto y Cifrado:</td>
                                                <td style="font-family: monospace;">Puerto {{ $diagnostics['port'] ?? 'N/A' }} ({{ strtoupper($diagnostics['encryption'] ?? 'TLS') }})</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #1e293b;">Usuario Remitente:</td>
                                                <td style="font-family: monospace;">{{ $diagnostics['username'] ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #1e293b;">Nombre del Remitente:</td>
                                                <td>{{ $diagnostics['from_name'] ?? config('institutional.name') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-weight: bold; color: #1e293b;">Fecha y Hora de Prueba:</td>
                                                <td>{{ $diagnostics['tested_at'] ?? now()->format('d/m/Y h:i:s A') }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #f8fafc; border-radius: 8px; padding: 12px; font-size: 11px; color: #64748b; text-align: center; margin-bottom: 15px;">
                                Las notificaciones, avisos de asignación y comunicados oficiales operarán bajo esta configuración.
                            </div>

                        </td>
                    </tr>

                    <!-- Footer Institucional -->
                    <tr>
                        <td style="background-color: #0F172A; padding: 20px; text-align: center; border-top: 1px solid #1e293b;">
                            <p style="color: #cbd5e1; margin: 0 0 6px 0; font-size: 13px; font-weight: bold; text-align: center;">
                                {{ $setting->institution ?? config('institutional.organization') }}
                            </p>
                            <p style="color: #94a3b8; margin: 0 0 4px 0; font-size: 11px; text-align: center;">
                                {{ $setting->system_name ?? config('institutional.name') }}
                            </p>
                            <p style="color: #64748b; margin: 0; font-size: 11px; text-align: center;">
                                @if(!empty($setting->phone))Tel: {{ $setting->phone }} &bull; @endif Correo: {{ $setting->mail_from_address ?? config('mail.from.address') }}
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
