<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contabillete;
use App\Models\Computadora;
use App\Models\Impresora;
use App\Models\Mantenimiento;
use App\Models\User;
use Illuminate\Http\Request;

class MantenimientoController extends Controller
{
    public function index(Request $request)
    {
        $query = Mantenimiento::with('tecnico')
            ->orderBy('fecha_mantenimiento', 'desc')
            ->orderBy('id', 'desc');

        if ($request->filled('mantenible_type')) {
            $query->where('mantenible_type', $request->mantenible_type);
        }

        if ($request->filled('mantenible_id')) {
            $query->where('mantenible_id', $request->mantenible_id);
        }

        if ($request->filled('tipo_mantenimiento')) {
            $query->where('tipo_mantenimiento', $request->tipo_mantenimiento);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('descripcion_mantenimiento', 'like', "%{$search}%")
                  ->orWhere('fallas_detectadas', 'like', "%{$search}%")
                  ->orWhere('soluciones_aplicadas', 'like', "%{$search}%")
                  ->orWhere('observaciones', 'like', "%{$search}%");
            });
        }

        // Modal Historial para un activo específico desde Computadoras / Impresoras / Contabilletes
        if ($request->ajax() && $request->filled('mantenible_type') && $request->filled('mantenible_id')) {
            $mantenibleType = $request->mantenible_type;
            $mantenibleId = (int) $request->mantenible_id;
            $activo = $this->resolveActivo($mantenibleType, $mantenibleId);
            $mantenimientos = $query->get();

            return view('admin.mantenimientos.partials.modal-historial', compact('mantenimientos', 'activo', 'mantenibleType', 'mantenibleId'));
        }

        $mantenimientos = $query->paginate(15)->withQueryString();

        // Precargar metadatos de activos para la vista unificada
        $activosMap = $this->buildActivosMap($mantenimientos->getCollection());

        if ($request->ajax()) {
            return view('admin.mantenimientos.partials.table', compact('mantenimientos', 'activosMap'))->render();
        }

        $stats = [
            'total'       => Mantenimiento::count(),
            'preventivos' => Mantenimiento::where('tipo_mantenimiento', 'Preventivo')->count(),
            'correctivos' => Mantenimiento::where('tipo_mantenimiento', 'Correctivo')->count(),
            'mes_actual'  => Mantenimiento::whereMonth('fecha_mantenimiento', now()->month)
                                ->whereYear('fecha_mantenimiento', now()->year)
                                ->count(),
        ];

        return view('admin.mantenimientos.index', compact('mantenimientos', 'activosMap', 'stats'));
    }

    public function create(Request $request)
    {
        $tecnicos = User::orderBy('name')->get(['id', 'name']);

        if ($request->ajax() && $request->filled('mantenible_type') && $request->filled('mantenible_id')) {
            $mantenibleType = $request->mantenible_type;
            $mantenibleId = (int) $request->mantenible_id;
            $activo = $this->resolveActivo($mantenibleType, $mantenibleId);

            return view('admin.mantenimientos.partials.modal-create', compact('activo', 'mantenibleType', 'mantenibleId', 'tecnicos'));
        }

        $equipos = Computadora::orderBy('nombre_dispositivo')->get(['id', 'nombre_dispositivo', 'numero_serie']);
        $impresoras = Impresora::with(['marca', 'modelo'])->orderBy('id', 'desc')->get();
        $contabilletes = Contabillete::with(['marca', 'modelo'])->orderBy('id', 'desc')->get();

        if ($request->ajax()) {
            return view('admin.mantenimientos.partials.modal-create-general', compact('equipos', 'impresoras', 'contabilletes', 'tecnicos'));
        }

        return view('admin.mantenimientos.create', compact('equipos', 'impresoras', 'contabilletes', 'tecnicos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mantenible_type'           => 'required|in:equipo,impresora,contabillete',
            'mantenible_id'             => 'required|integer|min:1',
            'tecnico_id'                => 'nullable|exists:users,id',
            'tipo_mantenimiento'        => 'required|in:Preventivo,Correctivo',
            'fecha_mantenimiento'       => 'required|date',
            'descripcion_mantenimiento' => 'required|string',
            'fallas_detectadas'         => 'nullable|string',
            'soluciones_aplicadas'      => 'nullable|string',
            'observaciones'             => 'nullable|string',
        ]);

        $validated['tecnico_id'] = $validated['tecnico_id'] ?? auth()->id();

        $mantenimiento = Mantenimiento::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success'       => true,
                'message'       => 'Mantenimiento registrado correctamente.',
                'mantenimiento' => $mantenimiento,
            ]);
        }

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento registrado correctamente.');
    }

    public function show(Request $request, Mantenimiento $mantenimiento)
    {
        $mantenimiento->load('tecnico');
        $activo = $this->resolveActivo($mantenimiento->mantenible_type, (int) $mantenimiento->mantenible_id);

        if ($request->ajax()) {
            return view('admin.mantenimientos.partials.modal-show', compact('mantenimiento', 'activo'));
        }

        return view('admin.mantenimientos.show', compact('mantenimiento', 'activo'));
    }

    public function edit(Request $request, Mantenimiento $mantenimiento)
    {
        $equipos = Computadora::orderBy('nombre_dispositivo')->get(['id', 'nombre_dispositivo', 'numero_serie']);
        $impresoras = Impresora::with(['marca', 'modelo'])->orderBy('id', 'desc')->get();
        $contabilletes = Contabillete::with(['marca', 'modelo'])->orderBy('id', 'desc')->get();
        $tecnicos = User::orderBy('name')->get(['id', 'name']);
        $activo = $this->resolveActivo($mantenimiento->mantenible_type, (int) $mantenimiento->mantenible_id);

        if ($request->ajax()) {
            return view('admin.mantenimientos.partials.modal-edit', compact('mantenimiento', 'activo', 'equipos', 'impresoras', 'contabilletes', 'tecnicos'));
        }

        return view('admin.mantenimientos.edit', compact('mantenimiento', 'equipos', 'impresoras', 'contabilletes', 'tecnicos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'mantenible_type'           => 'required|in:equipo,impresora,contabillete',
            'mantenible_id'             => 'required|integer|min:1',
            'tecnico_id'                => 'nullable|exists:users,id',
            'tipo_mantenimiento'        => 'required|in:Preventivo,Correctivo',
            'fecha_mantenimiento'       => 'required|date',
            'descripcion_mantenimiento' => 'required|string',
            'fallas_detectadas'         => 'nullable|string',
            'soluciones_aplicadas'      => 'nullable|string',
            'observaciones'             => 'nullable|string',
        ]);

        $mantenimiento->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Mantenimiento actualizado correctamente.']);
        }

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(Request $request, Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Mantenimiento eliminado correctamente.']);
        }

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento eliminado correctamente.');
    }

    protected function resolveActivo(string $type, int $id): mixed
    {
        return match ($type) {
            'equipo'       => Computadora::with(['modelo.marca', 'oficina.agencia'])->find($id),
            'impresora'    => Impresora::with(['marca', 'modelo', 'oficina.agencia'])->find($id),
            'contabillete' => Contabillete::with(['marca', 'modelo', 'oficina.agencia'])->find($id),
            default        => null,
        };
    }

    protected function buildActivosMap($collection): array
    {
        $equipoIds = $collection->where('mantenible_type', 'equipo')->pluck('mantenible_id')->unique()->filter();
        $impIds    = $collection->where('mantenible_type', 'impresora')->pluck('mantenible_id')->unique()->filter();
        $contIds   = $collection->where('mantenible_type', 'contabillete')->pluck('mantenible_id')->unique()->filter();

        $map = [];

        if ($equipoIds->isNotEmpty()) {
            foreach (Computadora::with(['modelo.marca', 'oficina'])->whereIn('id', $equipoIds)->get() as $e) {
                $map["equipo_{$e->id}"] = [
                    'nombre'  => $e->nombre_dispositivo,
                    'detalle' => trim(($e->modelo?->marca?->nombre_marca ?? '') . ' ' . ($e->modelo?->nombre_modelo ?? '')),
                    'serie'   => $e->numero_serie ?? 'S/N',
                    'oficina' => $e->oficina?->nombre_oficina ?? '—',
                ];
            }
        }

        if ($impIds->isNotEmpty()) {
            foreach (Impresora::with(['marca', 'modelo', 'oficina'])->whereIn('id', $impIds)->get() as $i) {
                $map["impresora_{$i->id}"] = [
                    'nombre'  => trim(($i->marca?->nombre_marca ?? '') . ' ' . ($i->modelo?->nombre_modelo ?? 'Impresora')),
                    'detalle' => $i->tipo_impresora ?? 'Impresora',
                    'serie'   => $i->serie_impresora ?? 'S/N',
                    'oficina' => $i->oficina?->nombre_oficina ?? '—',
                ];
            }
        }

        if ($contIds->isNotEmpty()) {
            foreach (Contabillete::with(['marca', 'modelo', 'oficina'])->whereIn('id', $contIds)->get() as $c) {
                $map["contabillete_{$c->id}"] = [
                    'nombre'  => trim(($c->marca?->nombre_marca ?? '') . ' ' . ($c->modelo?->nombre_modelo ?? 'Contabillete')),
                    'detalle' => $c->tipo_contabilletes ?? 'Contadora',
                    'serie'   => $c->serie_contabilletes ?? 'S/N',
                    'oficina' => $c->oficina?->nombre_oficina ?? '—',
                ];
            }
        }

        return $map;
    }
}
