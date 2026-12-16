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
        $query = Mantenimiento::with('tecnico')->orderBy('fecha_mantenimiento', 'desc')->orderBy('id', 'desc');

        if ($request->filled('mantenible_type')) {
            $query->where('mantenible_type', $request->mantenible_type);
        }

        if ($request->filled('mantenible_id')) {
            $query->where('mantenible_id', $request->mantenible_id);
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

        if ($request->ajax() && $request->filled('mantenible_type') && $request->filled('mantenible_id')) {
            $mantenibleType = $request->mantenible_type;
            $mantenibleId = (int) $request->mantenible_id;
            $activo = $this->resolveActivo($mantenibleType, $mantenibleId);
            $mantenimientos = $query->get();

            return view('admin.mantenimientos.partials.modal-historial', compact('mantenimientos', 'activo', 'mantenibleType', 'mantenibleId'));
        }

        $mantenimientos = $query->paginate(20)->withQueryString();

        if ($request->ajax()) {
            $mantenibleType = $request->input('mantenible_type', 'equipo');
            $mantenibleId = $request->input('mantenible_id');
            $activo = match ($mantenibleType) {
                'equipo'       => $mantenibleId ? Equipo::with('modelo.marca')->find($mantenibleId) : null,
                'impresora'    => $mantenibleId ? Impresora::find($mantenibleId) : null,
                'contabillete' => $mantenibleId ? Contabillete::find($mantenibleId) : null,
                default        => null,
            };

            return view('admin.mantenimientos.partials.modal-historial', compact('mantenimientos', 'mantenibleType', 'activo'));
        }

        return view('admin.mantenimientos.index', compact('mantenimientos'));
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
        $impresoras = Impresora::orderBy('marca_impresora')->get(['id', 'tipo_impresora', 'marca_impresora', 'modelo_impresora', 'serie_impresora']);
        $contabilletes = Contabillete::orderBy('marca_contabilletes')->get(['id', 'marca_contabilletes', 'modelo_contabilletes', 'serie_contabilletes']);

        return view('admin.mantenimientos.create', compact('equipos', 'impresoras', 'contabilletes', 'tecnicos'));
    }

    protected function resolveActivo(string $type, int $id): mixed
    {
        return match ($type) {
            'equipo'       => Computadora::with(['modelo.marca', 'oficina'])->find($id),
            'impresora'    => Impresora::with('oficina')->find($id),
            'contabillete' => Contabillete::with('oficina')->find($id),
            default        => null,
        };
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mantenible_type' => 'required|in:equipo,impresora,contabillete',
            'mantenible_id' => 'required|integer|min:1',
            'tecnico_id' => 'nullable|exists:users,id',
            'tipo_mantenimiento' => 'required|in:Preventivo,Correctivo',
            'fecha_mantenimiento' => 'required|date',
            'descripcion_mantenimiento' => 'required|string',
            'fallas_detectadas' => 'nullable|string',
            'soluciones_aplicadas' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $validated['tecnico_id'] = $validated['tecnico_id'] ?? auth()->id();

        Mantenimiento::create($validated);

        if ($validated['mantenible_type'] === 'equipo') {
            Computadora::where('id', $validated['mantenible_id'])
                ->update(['fecha_mantenimiento' => $validated['fecha_mantenimiento']]);
        }

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Mantenimiento registrado correctamente.']);
        }

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento registrado correctamente.');
    }

    public function show(Mantenimiento $mantenimiento)
    {
        $mantenimiento->load('tecnico');
        return view('admin.mantenimientos.show', compact('mantenimiento'));
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        $equipos = Computadora::orderBy('nombre_dispositivo')->get(['id', 'nombre_dispositivo', 'numero_serie']);
        $impresoras = Impresora::orderBy('marca_impresora')->get(['id', 'tipo_impresora', 'marca_impresora', 'modelo_impresora', 'serie_impresora']);
        $contabilletes = Contabillete::orderBy('marca_contabilletes')->get(['id', 'marca_contabilletes', 'modelo_contabilletes', 'serie_contabilletes']);
        $tecnicos = User::orderBy('name')->get(['id', 'name']);

        return view('admin.mantenimientos.edit', compact('mantenimiento', 'equipos', 'impresoras', 'contabilletes', 'tecnicos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $validated = $request->validate([
            'mantenible_type' => 'required|in:equipo,impresora,contabillete',
            'mantenible_id' => 'required|integer|min:1',
            'tecnico_id' => 'nullable|exists:users,id',
            'tipo_mantenimiento' => 'required|in:Preventivo,Correctivo',
            'fecha_mantenimiento' => 'required|date',
            'descripcion_mantenimiento' => 'required|string',
            'fallas_detectadas' => 'nullable|string',
            'soluciones_aplicadas' => 'nullable|string',
            'observaciones' => 'nullable|string',
        ]);

        $mantenimiento->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Mantenimiento actualizado correctamente.']);
        }

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento actualizado correctamente.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();

        return redirect()->route('admin.mantenimientos.index')->with('success', 'Mantenimiento eliminado correctamente.');
    }
}
