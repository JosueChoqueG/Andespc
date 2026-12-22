<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Computadora;
use App\Models\Oficina;
use App\Models\Agencia;
use App\Models\TipoEquipo;
use App\Models\Hardware;
use App\Models\Modelo;
use App\Models\SistemaOperativo;
use App\Models\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ComputadoraController extends Controller
{
    public function index(Request $request)
    {
        // Si se solicitan sugerencias vía AJAX / parámetro
        if ($request->has('autocomplete') || $request->routeIs('equipos.sugerencias')) {
            return $this->sugerencias($request);
        }

        $query = Computadora::with([
            'oficina',
            'oficina.agencia',
            'tipoEquipo',
            'hardware',
            'modelo.marca',
            'sistemaOperativo',
            'responsable'
        ]);

        // 🔎 Buscar en múltiples campos (serie, dispositivo, IP, MAC, responsable, marca, modelo, tipo)
        $searchTerm = trim($request->input('serie') ?? $request->input('search') ?? '');
        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('numero_serie', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nombre_dispositivo', 'like', '%' . $searchTerm . '%')
                  ->orWhere('direccion_ip', 'like', '%' . $searchTerm . '%')
                  ->orWhere('direccion_mac', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('responsable', function ($r) use ($searchTerm) {
                      $r->where('nombre_responsable', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('modelo.marca', function ($m) use ($searchTerm) {
                      $m->where('nombre_marca', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('modelo', function ($m) use ($searchTerm) {
                      $m->where('nombre_modelo', 'like', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('tipoEquipo', function ($t) use ($searchTerm) {
                      $t->where('nombre_tipo', 'like', '%' . $searchTerm . '%');
                  });
            });
        }

        // 🏢 Filtrar por oficina
        $oficinaId = $request->input('oficina') ?? $request->input('oficina_id');
        if (!empty($oficinaId)) {
            $query->where('oficina_id', $oficinaId);
        }

        // 🏛️ Filtrar por agencia
        $agenciaId = $request->input('agencia') ?? $request->input('agencia_id');
        if (!empty($agenciaId)) {
            $query->whereHas('oficina', function ($q) use ($agenciaId) {
                $q->where('agencia_id', $agenciaId);
            });
        }

        // ⚡ Filtrar por estado
        if ($request->filled('estado_equipo')) {
            $query->where('estado_equipo', $request->estado_equipo);
        }

        $equipos = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();

        if ($request->ajax()) {
            return view('admin.computadoras.partials.table', compact('equipos'))->render();
        }

        // Necesario para los selects de los filtros sólo en carga inicial
        $oficinas = Oficina::orderBy('nombre_oficina')->get();
        $agencias = Agencia::orderBy('nombre_agencia')->get();

        return view('admin.computadoras.index', compact('equipos', 'oficinas', 'agencias'));
    }

    /**
     * Devuelve coincidencias en JSON para autocompletado en tiempo real.
     */
    public function sugerencias(Request $request)
    {
        $term = trim($request->input('q') ?? $request->input('serie') ?? $request->input('search') ?? '');
        if ($term === '') {
            return response()->json([]);
        }

        $query = Computadora::with([
            'oficina.agencia',
            'modelo.marca',
            'responsable',
            'tipoEquipo'
        ]);

        $query->where(function ($q) use ($term) {
            $q->where('numero_serie', 'like', "%{$term}%")
              ->orWhere('nombre_dispositivo', 'like', "%{$term}%")
              ->orWhere('direccion_ip', 'like', "%{$term}%")
              ->orWhere('direccion_mac', 'like', "%{$term}%")
              ->orWhereHas('responsable', function ($r) use ($term) {
                  $r->where('nombre_responsable', 'like', "%{$term}%");
              })
              ->orWhereHas('modelo.marca', function ($m) use ($term) {
                  $m->where('nombre_marca', 'like', "%{$term}%");
              })
              ->orWhereHas('modelo', function ($m) use ($term) {
                  $m->where('nombre_modelo', 'like', "%{$term}%");
              })
              ->orWhereHas('tipoEquipo', function ($t) use ($term) {
                  $t->where('nombre_tipo', 'like', "%{$term}%");
              });
        });

        // Filtrar por oficina / agencia si están presentes en la petición
        if ($request->filled('oficina')) {
            $query->where('oficina_id', $request->oficina);
        }
        if ($request->filled('agencia')) {
            $query->whereHas('oficina', fn($q) => $q->where('agencia_id', $request->agencia));
        }
        if ($request->filled('estado_equipo')) {
            $query->where('estado_equipo', $request->estado_equipo);
        }

        $equipos = $query->take(8)->get();

        $resultados = $equipos->map(function ($equipo) {
            $serie = $equipo->numero_serie ?: 'S/N';
            $nombre = $equipo->nombre_dispositivo ?: 'Equipo';
            $marca = $equipo->modelo?->marca?->nombre_marca ?? '';
            $modelo = $equipo->modelo?->nombre_modelo ?? '';
            $marcaModelo = trim($marca . ' ' . $modelo);
            $responsable = $equipo->responsable?->nombre_responsable ?? 'Sin asignar';
            $oficina = $equipo->oficina?->nombre_oficina ?? 'Sin oficina';

            return [
                'id'          => $equipo->id,
                'serie'       => $equipo->numero_serie,
                'value'       => $equipo->numero_serie ?: $equipo->nombre_dispositivo,
                'nombre'      => $nombre,
                'marcaModelo' => $marcaModelo,
                'responsable' => $responsable,
                'oficina'     => $oficina,
                'estado'      => $equipo->estado_equipo,
            ];
        });

        return response()->json($resultados);
    }

    public function create(Request $request)
    {
        $oficinas = Oficina::with('agencia')->orderBy('nombre_oficina')->get();
        $tipos = TipoEquipo::orderBy('nombre_tipo')->get();
        $hardwares = Hardware::all();
        $modelos = Modelo::with('marca')->orderBy('nombre_modelo')->get();
        $sistemas = SistemaOperativo::orderBy('nombre_so')->get();
        $responsables = Responsable::orderBy('nombre_responsable')->get();

        if ($request->ajax()) {
            return view('admin.computadoras.partials.modal-create', compact('oficinas', 'tipos', 'hardwares', 'modelos', 'sistemas', 'responsables'))->render();
        }

        return redirect()->route('admin.computadoras.index');
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre_dispositivo' => 'required|string|max:100',
            'numero_serie' => 'nullable|string|max:100|unique:computadoras,numero_serie',
            'direccion_ip' => 'nullable|string|max:45',
            'direccion_mac' => 'nullable|string|max:17',
            'fecha_adquisicion' => 'nullable|date',
            'estado_equipo' => 'required|in:Operativo,Operativo con Observacion,En mantenimiento,Fuera de servicio,Baja',
            'oficina_id' => 'required|exists:oficinas,id',
            'tipoequipo_id' => 'required|exists:tipoequipos,id',
            'hardware_id' => 'required|exists:hardwares,id',
            'modelo_id' => 'required|exists:modelos,id',
            'sistemaoperativo_id' => 'required|exists:sistemaoperativos,id',
            'responsable_id' => 'nullable|exists:responsables,id',
            'vpn_cusco' => 'nullable|in:Sí,No,Si,no,si',
            'vpn_abancay' => 'nullable|in:Sí,No,Si,no,si',
            'antivirus' => 'nullable|string|max:100',
            'depreciacion_anual' => 'nullable|numeric|min:0|max:999.99',
            'programas_instalados' => 'nullable|string',
            'licencias' => 'nullable|string',
            'copias_seguridad' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Error en el formulario: ' . $validator->errors()->first());
        }

        $validated = $validator->validated();
        if (!empty($validated['vpn_cusco'])) {
            $validated['vpn_cusco'] = in_array(mb_strtolower($validated['vpn_cusco']), ['sí', 'si']) ? 'Sí' : 'No';
        }
        if (!empty($validated['vpn_abancay'])) {
            $validated['vpn_abancay'] = in_array(mb_strtolower($validated['vpn_abancay']), ['sí', 'si']) ? 'Sí' : 'No';
        }

        $equipo = Computadora::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Equipo registrado correctamente.',
                'equipo' => $equipo
            ]);
        }

        return redirect()->route('admin.computadoras.index')->with('success', 'Equipo creado correctamente.');
    }

    public function show(Request $request, Computadora $computadora)
    {
        $equipo = $computadora;
        $equipo->load(['oficina.agencia', 'tipoEquipo', 'hardware', 'modelo.marca', 'sistemaOperativo', 'responsable', 'mantenimientos']);
        if ($request->ajax()) {
            return view('admin.computadoras.partials.modal-show', compact('equipo'))->render();
        }
        return redirect()->route('admin.computadoras.index');
    }

    public function edit(Request $request, Computadora $computadora)
    {
        $equipo = $computadora;
        $oficinas = Oficina::with('agencia')->orderBy('nombre_oficina')->get();
        $tipoequipos = TipoEquipo::orderBy('nombre_tipo')->get();
        $hardwares = Hardware::all();
        $modelos = Modelo::with('marca')->orderBy('nombre_modelo')->get();
        $sistemas = SistemaOperativo::orderBy('nombre_so')->get();
        $responsables = Responsable::orderBy('nombre_responsable')->get();

        if ($request->ajax()) {
            return view('admin.computadoras.partials.modal-edit', compact('equipo', 'oficinas', 'tipoequipos', 'hardwares', 'modelos', 'sistemas', 'responsables'))->render();
        }

        return redirect()->route('admin.computadoras.index');
    }

    public function update(Request $request, Computadora $computadora)
    {
        $equipo = $computadora;
        $validator = Validator::make($request->all(), [
            'nombre_dispositivo' => 'required|string|max:100',
            'numero_serie' => 'nullable|string|max:100|unique:computadoras,numero_serie,' . $equipo->id,
            'direccion_ip' => 'nullable|string|max:45',
            'direccion_mac' => 'nullable|string|max:17',
            'fecha_adquisicion' => 'nullable|date',
            'estado_equipo' => 'required|in:Operativo,Operativo con Observacion,En mantenimiento,Fuera de servicio,Baja',
            'oficina_id' => 'required|exists:oficinas,id',
            'tipoequipo_id' => 'required|exists:tipoequipos,id',
            'hardware_id' => 'required|exists:hardwares,id',
            'modelo_id' => 'required|exists:modelos,id',
            'sistemaoperativo_id' => 'required|exists:sistemaoperativos,id',
            'responsable_id' => 'nullable|exists:responsables,id',
            'vpn_cusco' => 'nullable|in:Sí,No,Si,no,si',
            'vpn_abancay' => 'nullable|in:Sí,No,Si,no,si',
            'antivirus' => 'nullable|string|max:100',
            'depreciacion_anual' => 'nullable|numeric|min:0|max:999.99',
            'programas_instalados' => 'nullable|string',
            'licencias' => 'nullable|string',
            'copias_seguridad' => 'nullable|string',
            'observacion' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Error en el formulario: ' . $validator->errors()->first());
        }

        $validated = $validator->validated();
        if (!empty($validated['vpn_cusco'])) {
            $validated['vpn_cusco'] = in_array(mb_strtolower($validated['vpn_cusco']), ['sí', 'si']) ? 'Sí' : 'No';
        }
        if (!empty($validated['vpn_abancay'])) {
            $validated['vpn_abancay'] = in_array(mb_strtolower($validated['vpn_abancay']), ['sí', 'si']) ? 'Sí' : 'No';
        }

        $equipo->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Equipo actualizado correctamente.',
                'equipo' => $equipo
            ]);
        }

        return redirect()->route('admin.computadoras.index')->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Request $request, Computadora $computadora)
    {
        $equipo = $computadora;
        $equipo->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Computadora eliminada correctamente.',
            ]);
        }

        return redirect()->route('admin.computadoras.index')->with('success', 'Computadora eliminada correctamente.');
    }

    public function exportarExcel(Request $request)
    {
        $query = Computadora::with([
            'oficina.agencia',
            'tipoEquipo',
            'hardware',
            'modelo.marca',
            'sistemaOperativo',
            'responsable',
        ]);

        $searchTerm = trim($request->input('serie') ?? $request->input('search') ?? '');
        if ($searchTerm !== '') {
            $query->where(function ($q) use ($searchTerm) {
                $q->where('numero_serie', 'like', '%' . $searchTerm . '%')
                  ->orWhere('nombre_dispositivo', 'like', '%' . $searchTerm . '%')
                  ->orWhere('direccion_ip', 'like', '%' . $searchTerm . '%')
                  ->orWhere('direccion_mac', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('responsable', fn($r) => $r->where('nombre_responsable', 'like', '%' . $searchTerm . '%'))
                  ->orWhereHas('modelo.marca', fn($m) => $m->where('nombre_marca', 'like', '%' . $searchTerm . '%'))
                  ->orWhereHas('modelo', fn($m) => $m->where('nombre_modelo', 'like', '%' . $searchTerm . '%'))
                  ->orWhereHas('tipoEquipo', fn($t) => $t->where('nombre_tipo', 'like', '%' . $searchTerm . '%'));
            });
        }
        $oficinaId = $request->input('oficina') ?? $request->input('oficina_id');
        if (!empty($oficinaId)) {
            $query->where('oficina_id', $oficinaId);
        }
        $agenciaId = $request->input('agencia') ?? $request->input('agencia_id');
        if (!empty($agenciaId)) {
            $query->whereHas('oficina', fn($q) => $q->where('agencia_id', $agenciaId));
        }
        if ($request->filled('estado_equipo')) {
            $query->where('estado_equipo', $request->estado_equipo);
        }

        $equipos = $query->orderBy('id', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Equipos');

        // ── Cabeceras ──────────────────────────────────────────────────────────
        $columnas = [
            'A' => 'CÓDIGO AGENCIA',
            'B' => 'NOMBRE DE AGENCIA',
            'C' => 'NOMBRE DE OFICINA',
            'D' => 'NOMBRE EQUIPO',
            'E' => 'SERIE',
            'F' => 'MARCA',
            'G' => 'MODELO',
            'H' => 'TIPO',
            'I' => 'SISTEMA OPERATIVO',
            'J' => 'IP',
            'K' => 'MAC',
            'L' => 'FECHA DE COMPRA',
            'M' => 'FECHA MANT. PC',
            'N' => 'RESPONSABLE',
            'O' => 'ESTADO',
            'P' => 'CPU / PROCESADOR',
            'Q' => 'RAM (GB)',
            'R' => 'DISCO / ALMACENAMIENTO',
            'S' => 'ANTIVIRUS',
        ];

        foreach ($columnas as $col => $titulo) {
            $celda = $col . '1';
            $sheet->setCellValue($celda, $titulo);
            $sheet->getStyle($celda)->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1F6FEB']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
            ]);
        }

        // ── Filas de datos ─────────────────────────────────────────────────────
        $fila = 2;
        foreach ($equipos as $equipo) {
            $datos = [
                'A' => $equipo->oficina?->agencia?->codigo_agencia ?? 'N/A',
                'B' => $equipo->oficina?->agencia?->nombre_agencia  ?? 'N/A',
                'C' => $equipo->oficina?->nombre_oficina             ?? 'N/A',
                'D' => $equipo->nombre_dispositivo                   ?? 'N/A',
                'E' => $equipo->numero_serie                         ?? 'N/A',
                'F' => $equipo->modelo?->marca?->nombre_marca        ?? 'N/A',
                'G' => $equipo->modelo?->nombre_modelo               ?? 'N/A',
                'H' => $equipo->tipoEquipo?->nombre_tipo             ?? 'N/A',
                'I' => $equipo->sistema_operativo_completo           ?? 'N/A',
                'J' => $equipo->direccion_ip                         ?? 'N/A',
                'K' => $equipo->direccion_mac                        ?? 'N/A',
                'L' => $equipo->fecha_adquisicion?->format('d/m/Y')  ?? 'N/A',
                'M' => $equipo->ultimoMantenimiento?->fecha_mantenimiento?->format('d/m/Y') ?? 'N/A',
                'N' => $equipo->responsable?->nombre_responsable     ?? 'N/A',
                'O' => $equipo->estado_equipo                        ?? 'N/A',
                'P' => $equipo->hardware?->procesador                ?? 'N/A',
                'Q' => $equipo->hardware?->ram_gb                    ?? 'N/A',
                'R' => ($equipo->hardware?->almacenamiento_gb ?? 'N/A')
                        . ' ' . ($equipo->hardware?->tipo_almacenamiento ?? ''),
                'S' => $equipo->antivirus                            ?? 'N/A',
            ];

            foreach ($datos as $col => $valor) {
                $sheet->setCellValue($col . $fila, $valor);
                $sheet->getStyle($col . $fila)->applyFromArray([
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCCCCCC']]],
                    'fill'    => $fila % 2 === 0
                        ? ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFF0F6FF']]
                        : ['fillType' => Fill::FILL_NONE],
                ]);
            }

            $fila++;
        }

        // ── Ancho automático de columnas ───────────────────────────────────────
        foreach (array_keys($columnas) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // ── Descarga ───────────────────────────────────────────────────────────
        $writer   = new Xlsx($spreadsheet);
        $fileName = 'Reporte_Equipos_' . now()->format('Ymd_His') . '.xlsx';
        $tmpFile  = tempnam(sys_get_temp_dir(), 'equipo_excel_');
        $writer->save($tmpFile);

        return response()->download($tmpFile, $fileName)->deleteFileAfterSend(true);
    }

    public function hojaVida($id)
    {
        $equipo = Computadora::with(['oficina.agencia', 'tipoEquipo', 'hardware', 'modelo.marca', 'sistemaOperativo', 'responsable'])
            ->findOrFail($id);

        $tecnico = \Illuminate\Support\Facades\Auth::user()->name ?? 'Josue Choque Gomez';

        $historialMantenimientos = \App\Models\Mantenimiento::where('mantenible_type', 'equipo')
            ->where('mantenible_id', $equipo->id)
            ->orderBy('fecha_mantenimiento', 'desc')
            ->take(10)
            ->get();

        $fallasHistorial = \App\Models\Mantenimiento::where('mantenible_type', 'equipo')
            ->where('mantenible_id', $equipo->id)
            ->whereNotNull('fallas_detectadas')
            ->where('fallas_detectadas', '!=', '')
            ->orderBy('fecha_mantenimiento', 'desc')
            ->take(10)
            ->get();

        return view('admin.computadoras.hoja-vida', compact(
            'equipo',
            'tecnico',
            'historialMantenimientos',
            'fallasHistorial'
        ));
    }

    public function descargarHojaVidaPDF($id)
    {
        $equipo = Computadora::with(['oficina.agencia', 'tipoEquipo', 'hardware', 'modelo.marca', 'sistemaOperativo', 'responsable'])
            ->findOrFail($id);

        $tecnico = \Illuminate\Support\Facades\Auth::user()->name ?? 'Josue Choque Gomez';

        $historialMantenimientos = \App\Models\Mantenimiento::where('mantenible_type', 'equipo')
            ->where('mantenible_id', $equipo->id)
            ->orderBy('fecha_mantenimiento', 'desc')
            ->take(10)
            ->get();

        $fallasHistorial = \App\Models\Mantenimiento::where('mantenible_type', 'equipo')
            ->where('mantenible_id', $equipo->id)
            ->whereNotNull('fallas_detectadas')
            ->where('fallas_detectadas', '!=', '')
            ->orderBy('fecha_mantenimiento', 'desc')
            ->take(10)
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadview('admin.computadoras.hoja-vida-pdf', compact(
            'equipo',
            'tecnico',
            'historialMantenimientos',
            'fallasHistorial'
        ));

        $pdf->setPaper('A4', 'portrait');

        $serie = $equipo->numero_serie ?: $equipo->nombre_dispositivo ?: $equipo->id;
        return $pdf->download("Hoja-Vida-Equipo-{$serie}-" . date('Y-m-d') . ".pdf");
    }
}

