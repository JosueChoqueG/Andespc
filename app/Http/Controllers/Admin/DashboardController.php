<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computadora;
use App\Models\Impresora;
use App\Models\Termica;
use App\Models\Contabillete;
use App\Models\ServicioInternet;
use App\Models\Agencia;
use App\Models\Oficina;
use App\Models\Mantenimiento;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function index()
    {
        // 1. Métricas de Activos (KPIs)
        $totalEquipos = Computadora::count();
        $equiposOperativos = Computadora::where('estado_equipo', 'like', '%Operativo%')
            ->where('estado_equipo', 'not like', '%Observacion%')
            ->count();
        $equiposObservacion = Computadora::where('estado_equipo', 'like', '%Observacion%')->count();
        $equiposBaja = Computadora::whereIn('estado_equipo', ['Baja', 'De baja', 'Fuera de servicio'])->count();

        $totalImpresoras = Impresora::count();
        $totalTermicas = Termica::count();
        $totalContabilletes = Contabillete::count();
        $totalServicios = ServicioInternet::count();
        $totalAgencias = Agencia::count();
        $totalOficinas = Oficina::count();

        // 2. Métricas de Mantenimientos
        $totalMantenimientos = Mantenimiento::count();
        $mantenimientosPreventivos = Mantenimiento::where('tipo_mantenimiento', 'Preventivo')->count();
        $mantenimientosCorrectivos = Mantenimiento::where('tipo_mantenimiento', 'Correctivo')->count();

        // 3. Equipos por Estado
        $equiposPorEstado = Computadora::selectRaw('estado_equipo, COUNT(*) as total')
            ->whereNotNull('estado_equipo')
            ->groupBy('estado_equipo')
            ->orderByDesc('total')
            ->pluck('total', 'estado_equipo')
            ->toArray();

        // 4. Mantenimientos por Tipo de Activo
        $mantenimientosPorActivo = Mantenimiento::selectRaw('mantenible_type, COUNT(*) as total')
            ->groupBy('mantenible_type')
            ->orderByDesc('total')
            ->pluck('total', 'mantenible_type')
            ->toArray();

        // 5. Tendencia Mensual de Mantenimientos (Últimos 6 meses)
        $mesesData = [];
        for ($i = 5; $i >= 0; $i--) {
            $mesDate = Carbon::now()->subMonths($i);
            $key = $mesDate->format('Y-m');
            $mesesData[$key] = [
                'label' => ucfirst($mesDate->locale('es')->translatedFormat('M Y')),
                'total' => 0,
            ];
        }

        $mesesDb = Mantenimiento::selectRaw("DATE_FORMAT(fecha_mantenimiento, '%Y-%m') as mes, COUNT(*) as total")
            ->where('fecha_mantenimiento', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('mes')
            ->pluck('total', 'mes')
            ->toArray();

        foreach ($mesesDb as $mes => $count) {
            if (isset($mesesData[$mes])) {
                $mesesData[$mes]['total'] = $count;
            }
        }

        $tendenciaLabels = array_column($mesesData, 'label');
        $tendenciaTotales = array_column($mesesData, 'total');

        // 6. Mantenimientos Recientes
        $mantenimientosRecientes = Mantenimiento::with('tecnico')
            ->orderByDesc('fecha_mantenimiento')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'totalEquipos',
            'equiposOperativos',
            'equiposObservacion',
            'equiposBaja',
            'totalImpresoras',
            'totalTermicas',
            'totalContabilletes',
            'totalServicios',
            'totalAgencias',
            'totalOficinas',
            'totalMantenimientos',
            'mantenimientosPreventivos',
            'mantenimientosCorrectivos',
            'equiposPorEstado',
            'mantenimientosPorActivo',
            'tendenciaLabels',
            'tendenciaTotales',
            'mantenimientosRecientes'
        ));
    }
}
