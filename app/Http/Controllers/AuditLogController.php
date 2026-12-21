<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    protected function filtered(Request $request)
    {
        $query = ActivityLog::query();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%")
                  ->orWhere('user_name', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%");
            });
        }
        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }
        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }
        if ($from = $request->input('start_date')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('end_date')) {
            $query->whereDate('created_at', '<=', $to);
        }

        return $query->latest('created_at')->latest('id');
    }

    public function index(Request $request)
    {
        $logs = $this->filtered($request)->paginate(25)->withQueryString();
        $modules = ActivityLog::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        $stats = [
            'total' => ActivityLog::count(),
            'today' => ActivityLog::whereDate('created_at', today())->count(),
            'users_today' => ActivityLog::whereDate('created_at', today())->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
        ];

        return view('audit-logs.index', [
            'logs' => $logs,
            'modules' => $modules,
            'stats' => $stats,
            'search' => $request->input('search'),
            'action' => $request->input('action'),
            'module' => $request->input('module'),
        ]);
    }

    /** Exporta la bitácora filtrada a CSV (UTF-8 con BOM, abre directo en Excel). */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request);
        ActivityLog::record('seguridad', 'exportar_bitacora', 'Exportó la bitácora de auditoría a CSV.');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Fecha', 'Usuario', 'Correo', 'Rol', 'Módulo', 'Acción', 'Descripción', 'IP']);
            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    fputcsv($out, [
                        $r->created_at?->format('d/m/Y H:i:s'), $r->user_name, $r->user_email, $r->user_role,
                        $r->module_label, $r->action_label, $r->description, $r->ip_address,
                    ]);
                }
            });
            fclose($out);
        }, 'bitacora_' . now()->format('Ymd_His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
