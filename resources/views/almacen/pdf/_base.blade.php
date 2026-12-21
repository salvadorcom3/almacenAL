<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>@yield('titulo')</title>
<style>
    @page { margin: 26px 30px 40px; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 9.5px; color: #0F172A; }
    .cab { background: #0F172A; color: #fff; padding: 12px 14px; border-bottom: 3px solid #1E3A5F; }
    .cab h1 { font-size: 15px; margin: 0; }
    .cab p { margin: 2px 0 0; font-size: 9px; color: #CBD5E1; }
    .doc { float: right; text-align: right; font-size: 10px; }
    .doc b { font-size: 13px; display: block; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #0F2744; color: #fff; font-size: 8px; text-transform: uppercase; padding: 5px; text-align: left; }
    td { padding: 4px 5px; border-bottom: 0.5px solid #CBD5E1; }
    .r { text-align: right; } .c { text-align: center; } .mono { font-family: DejaVu Sans Mono, monospace; }
    .tot td { font-weight: bold; background: #F1F5F9; border-top: 1px solid #0F172A; }
    .grupo td { background: #E2E8F0; font-weight: bold; }
    .meta { width: 100%; margin-top: 10px; } .meta td { border: none; padding: 2px 0; } .meta .k { color: #64748B; width: 22%; }
    .firmas { width: 100%; margin-top: 55px; } .firmas td { border: none; text-align: center; padding: 0 10px; vertical-align: top; }
    .firmas .linea { border-top: 1px solid #0F172A; padding-top: 4px; }
    .pie { position: fixed; bottom: -24px; left: 0; right: 0; font-size: 7.5px; color: #64748B; border-top: 0.5px solid #CBD5E1; padding-top: 3px; }
</style>
</head>
<body>
<div class="cab">
    <div class="doc">@yield('documento')</div>
    <h1>{{ config('institutional.organization') }}</h1>
    <p>{{ config('institutional.name') }} · @yield('titulo')</p>
</div>
@yield('contenido')
<div class="pie">Generado el {{ now()->format('d/m/Y H:i') }} por {{ auth()->user()->name ?? 'Sistema' }} · {{ config('institutional.name') }}</div>
</body>
</html>
