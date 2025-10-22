<?php

namespace App\Http\Controllers\Visitante;

use App\Http\Controllers\Controller;
use App\Models\Visitante\Visitante;
use App\Models\VisitanteCodigo\VisitanteCodigo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VisitanteController extends Controller
{

    private $dateTimeSave;
    private $messageSuccessFalse;
    private $messageSuccessTrue;


    public function __construct()
    {
        date_default_timezone_set('America/Guatemala');

        $this->middleware('auth');
        $this->middleware('permission:visitantes-acceso', ['only' => ['index', 'listaVisitante',   'store', 'update']]);
        $this->middleware('permission:visitantes-crear', ['only' => ['store',]]);
        $this->middleware('permission:visitantes-editar', ['only' => ['update',]]);
        $this->middleware('permission:visitantes-generar-codigo', ['only' => ['guardarCodigoVisitante',]]);

        $this->middleware('permission:ver-visitantes-acceso', ['only' => ['indexVerVisitantes','listaVerCodigoVisitante']]);
        $this->middleware('permission:ver-visitantes-cambiar-estado', ['only' => ['cambioEstadoCodigoVisitante',]]);

        $this->dateTimeSave = date('Y-m-d H:i:s', strtotime(date('Y-m-d h:i:s A')));
        $this->messageSuccessFalse = response()->json(['success' => false]);
        $this->messageSuccessTrue = response()->json(['success' => true]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('visitante.index');
    }


    public function indexVerVisitantes()
    {
        return view('ver_visitantes.index');
    }


    public function listaVisitante(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaVisitante = DB::table('vw_cat_visitante')
                    ->where('id_usuario', '=', Auth::user()->id_usuario)
                    ->where('nombre', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                    ->where('apellido', 'LIKE', "%" . strip_tags($request->input('buscarApellido')) . "%")
                    ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                    ->paginate(strip_tags($request->input('numPagina')));

                return [
                    'paginacion' => [
                        'total' => $listaVisitante->total(), //'total'
                        'current_page' => $listaVisitante->currentPage(), //'pagina_actual'
                        'per_page' => $listaVisitante->perPage(), //'por_pagina'
                        'last_page' => $listaVisitante->lastPage(), //'ultima_pagina'
                        'from' => $listaVisitante->firstItem(), //'desde'
                        'to' => $listaVisitante->lastItem(), //'a'
                    ],
                    'visitante' => $listaVisitante,
                    'success'  => true
                ];
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function listaVerCodigoVisitante(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaVerCodigoVisitante = DB::table('vw_cat_codigo_visitante')
                    ->where('visitante', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                   // ->orderBy('estado', 'ASC')
                    ->orderBy('fecha_visita', 'DESC')
                    ->paginate(strip_tags($request->input('numPagina')));

                return [
                    'paginacion' => [
                        'total' => $listaVerCodigoVisitante->total(), //'total'
                        'current_page' => $listaVerCodigoVisitante->currentPage(), //'pagina_actual'
                        'per_page' => $listaVerCodigoVisitante->perPage(), //'por_pagina'
                        'last_page' => $listaVerCodigoVisitante->lastPage(), //'ultima_pagina'
                        'from' => $listaVerCodigoVisitante->firstItem(), //'desde'
                        'to' => $listaVerCodigoVisitante->lastItem(), //'a'
                    ],
                    'verVisitante' => $listaVerCodigoVisitante,
                    'success'  => true
                ];
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function listaCodigoVisitante(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaCodigoVisitante = DB::table('gen_codigo_visitante')
                    ->where('id_visitante', '=',  strip_tags($request->input('idVisitante')))
                    ->orderBy(strip_tags('fecha_visita'), 'desc')
                    ->paginate(5);

                return [

                    'codigoVisitante' => $listaCodigoVisitante,
                    'success'  => true
                ];
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $dato = DB::table('vw_gen_pago_estado_por_usuario')
                    ->where('id_usuario', '=', Auth::user()->id_usuario)
                    ->first();


                if (Auth::user()->tipo_usuario == 'RESIDENTE' || Auth::user()->tipo_usuario == 'EXTERNO') {
                    if ($dato->estado == 'SOLVENTE' || $dato->estado == 'SIN DATOS') {
                        $usuario = new Visitante();
                        $usuario->id_usuario_reg    = Auth::user()->id_usuario;
                        $usuario->nombre            = strtoupper(strip_tags($request->input('nombre')));
                        $usuario->apellido          = strtoupper(strip_tags($request->input('apellido')));
                        $usuario->apellido          = strtoupper(strip_tags($request->input('apellido')));
                        $usuario->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacion')));
                        $usuario->no_placa          = strtoupper(strip_tags($request->input('noPlaca')));
                        $usuario->tipo              = strtoupper(strip_tags($request->input('tipo')));
                        $usuario->comentario        = strtoupper(strip_tags($request->input('comentario')));
                        $usuario->created_at        = $this->dateTimeSave;
                        $usuario->save();
                        return [
                            'estado' => true,
                            'success'  => true
                        ];
                    } else {
                        return [
                            'estado' => false,
                            'success'  => true
                        ];
                    }
                } else {
                    $usuario = new Visitante();
                    $usuario->id_usuario_reg    = Auth::user()->id_usuario;
                    $usuario->nombre            = strtoupper(strip_tags($request->input('nombre')));
                    $usuario->apellido          = strtoupper(strip_tags($request->input('apellido')));
                    $usuario->apellido          = strtoupper(strip_tags($request->input('apellido')));
                    $usuario->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacion')));
                    $usuario->no_placa          = strtoupper(strip_tags($request->input('noPlaca')));
                    $usuario->tipo              = strtoupper(strip_tags($request->input('tipo')));
                    $usuario->comentario        = strtoupper(strip_tags($request->input('comentario')));
                    $usuario->created_at        = $this->dateTimeSave;
                    $usuario->save();
                    return [
                        'estado' => true,
                        'success'  => true
                    ];
                }
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function guardarCodigoVisitante(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $dato = DB::table('vw_gen_pago_estado_por_usuario')
                    ->where('id_usuario', '=', Auth::user()->id_usuario)
                    ->first();

                if (Auth::user()->tipo_usuario == 'RESIDENTE' || Auth::user()->tipo_usuario == 'EXTERNO') {
                    if ($dato->estado == 'SOLVENTE' || $dato->estado == 'SIN DATOS') {
                        $usuario = new VisitanteCodigo();
                        $usuario->id_visitante      = strip_tags($request->input('idVisitante'));
                        $usuario->id_usuario_reg    = Auth::user()->id_usuario;
                        $usuario->fecha_visita      = strip_tags($request->input('fechaVisita'));
                        $usuario->fecha_limite      = \Carbon\Carbon::parse(strip_tags($request->input('fechaVisita')))->addHours(24);
                        $usuario->codigo            = strip_tags($request->input('codigo'));
                        $usuario->cantidad_personas = strip_tags($request->input('cantidadPersonas'));
                        $usuario->comentario        = strtoupper(strip_tags($request->input('comentarioGenCodigo')));
                        $usuario->estado            = 'PENDIENTE INGRESAR';
                        $usuario->created_at        = $this->dateTimeSave;
                        $usuario->save();
                        return [
                            'estado' => true,
                            'success'  => true
                        ];
                    } else {
                        return [
                            'estado' => false,
                            'success'  => true
                        ];
                    }
                } else {
                    $usuario = new VisitanteCodigo();
                    $usuario->id_visitante      = strip_tags($request->input('idVisitante'));
                    $usuario->id_usuario_reg    = Auth::user()->id_usuario;
                    $usuario->fecha_visita      = strip_tags($request->input('fechaVisita'));
                    $usuario->fecha_limite      = \Carbon\Carbon::parse(strip_tags($request->input('fechaVisita')))->addHours(24);
                    $usuario->codigo            = strip_tags($request->input('codigo'));
                    $usuario->cantidad_personas = strip_tags($request->input('cantidadPersonas'));
                    $usuario->comentario        = strtoupper(strip_tags($request->input('comentarioGenCodigo')));
                    $usuario->estado            = 'PENDIENTE INGRESAR';
                    $usuario->created_at        = $this->dateTimeSave;
                    $usuario->save();
                    return [
                        'estado' => true,
                        'success'  => true
                    ];
                }
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {

        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $dato = DB::table('vw_gen_pago_estado_por_usuario')
                    ->where('id_usuario', '=', Auth::user()->id_usuario)
                    ->first();

                if (Auth::user()->tipo_usuario == 'RESIDENTE' || Auth::user()->tipo_usuario == 'EXTERNO') {
                    if ($dato->estado == 'SOLVENTE' || $dato->estado == 'SIN DATOS') {
                        $visitanteEdit = Visitante::find($request->idVisitante);
                        $visitanteEdit->id_usuario_edit   = Auth::user()->id_usuario;
                        $visitanteEdit->nombre            = strtoupper(strip_tags($request->input('nombre')));
                        $visitanteEdit->apellido          = strtoupper(strip_tags($request->input('apellido')));
                        $visitanteEdit->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacion')));
                        $visitanteEdit->no_placa          = strtoupper(strip_tags($request->input('noPlaca')));
                        $visitanteEdit->tipo              = strtoupper(strip_tags($request->input('tipo')));
                        $visitanteEdit->comentario        = strtoupper(strip_tags($request->input('comentario')));
                        $visitanteEdit->updated_at        = $this->dateTimeSave;
                        $visitanteEdit->save();
                        return [
                            'estado' => true,
                            'success'  => true
                        ];
                    } else {
                        return [
                            'estado' => false,
                            'success'  => true
                        ];
                    }
                } else {
                    $visitanteEdit = Visitante::find($request->idVisitante);
                    $visitanteEdit->id_usuario_edit   = Auth::user()->id_usuario;
                    $visitanteEdit->nombre            = strtoupper(strip_tags($request->input('nombre')));
                    $visitanteEdit->apellido          = strtoupper(strip_tags($request->input('apellido')));
                    $visitanteEdit->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacion')));
                    $visitanteEdit->no_placa          = strtoupper(strip_tags($request->input('noPlaca')));
                    $visitanteEdit->tipo              = strtoupper(strip_tags($request->input('tipo')));
                    $visitanteEdit->comentario        = strtoupper(strip_tags($request->input('comentario')));
                    $visitanteEdit->updated_at        = $this->dateTimeSave;
                    $visitanteEdit->save();
                    return [
                        'estado' => true,
                        'success'  => true
                    ];
                }
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function cambioEstadoCodigoVisitanteEntrada(Request $request)
    {

        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $residenteEdit = VisitanteCodigo::find($request->idCodigoVisitante);
                $residenteEdit->id_usuario_edit   = Auth::user()->id_usuario;
                $residenteEdit->estado            = 'DENTRO DE RESIDENCIA';
                $residenteEdit->fecha_entrada     = $this->dateTimeSave;
                $residenteEdit->updated_at        = $this->dateTimeSave;
                $residenteEdit->save();



                return $this->messageSuccessTrue;
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function cambioEstadoCodigoVisitanteSalida(Request $request)
    {

        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $residenteEdit = VisitanteCodigo::find($request->idCodigoVisitante);
                $residenteEdit->id_usuario_edit   = Auth::user()->id_usuario;
                $residenteEdit->estado            = 'FUERA DE RESIDENCIA';
                $residenteEdit->fecha_salida      = $this->dateTimeSave;
                $residenteEdit->updated_at        = $this->dateTimeSave;
                $residenteEdit->save();



                return $this->messageSuccessTrue;
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
