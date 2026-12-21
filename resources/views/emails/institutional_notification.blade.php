<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $emailSubject ?? 'Notificación Institucional' }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; margin: 0; padding: 0; background-color: #f1f5f9; color: #1e293b; }
        .wrapper { max-width: 600px; margin: 20px auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .header { background-color: #0F172A; padding: 24px 30px; border-bottom: 3px solid #1E3A5F; text-align: left; }
        .header h1 { margin: 0; color: #ffffff; font-size: 18px; font-weight: 800; letter-spacing: 0.5px; }
        .header p { margin: 4px 0 0 0; color: #94a3b8; font-size: 12px; }
        .content { padding: 30px; font-size: 14px; line-height: 1.6; color: #334155; }
        .content h2 { margin-top: 0; color: #0F172A; font-size: 18px; font-weight: 700; }
        .content p { margin-bottom: 16px; }
        .btn { display: inline-block; background-color: #0F172A; color: #ffffff !important; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-size: 13px; font-weight: 700; margin-top: 10px; }
        .footer { background-color: #f8fafc; padding: 20px 30px; text-align: center; border-top: 1px solid #e2e8f0; font-size: 11px; color: #64748b; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>{{ config('institutional.name', config('app.name', 'Sistema Institucional')) }}</h1>
            <p>{{ config('institutional.subtitle', 'Aviso Oficial de Sistema') }}</p>
        </div>

        <div class="content">
            <h2>{{ $heading ?? 'Aviso Institucional' }}</h2>

            @foreach($paragraphs as $p)
                <p>{{ $p }}</p>
            @endforeach

            @if(!empty($actionUrl) && !empty($actionText))
                <div style="margin-top: 25px; margin-bottom: 25px;">
                    <a href="{{ $actionUrl }}" class="btn">{{ $actionText }}</a>
                </div>
            @endif

            <p style="margin-top: 24px; font-size: 12px; color: #64748b;">
                Este es un mensaje generado automáticamente. Por favor no respondas a este correo.
            </p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('institutional.name', config('app.name')) }}. Todos los derechos reservados.</p>
            <p>Desarrollado por: <strong>{{ config('institutional.developer', 'Mauricio Cardoza') }}</strong></p>
        </div>
    </div>
</body>
</html>
