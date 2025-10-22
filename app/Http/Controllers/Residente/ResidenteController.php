<?php

namespace App\Http\Controllers\Residente;

use App\Http\Controllers\Controller;
use App\Models\Residente\Residente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ResidenteController extends Controller
{
    private $dateTimeSave;
    private $messageSuccessFalse;
    private $messageSuccessTrue;


    public function __construct()
    {
        date_default_timezone_set('America/Guatemala');
        $this->middleware('auth');
        $this->middleware('permission:residente-acceso', ['only' => ['index', 'listaResidente', 'store', 'update']]);
        $this->middleware('permission:residente-editar', ['only' => ['update',]]);

        $this->dateTimeSave = date('Y-m-d H:i:s', strtotime(date('Y-m-d h:i:s A')));
        $this->messageSuccessFalse = response()->json(['success' => false]);
        $this->messageSuccessTrue = response()->json(['success' => true]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('residente.index');
    }

    public function listaResidente(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaResidente = DB::table('vw_cat_residente')
                    ->where('nombre', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                    ->where('apellido', 'LIKE', "%" . strip_tags($request->input('buscarApellido')) . "%")
                    ->where('email', 'LIKE', "%" . strip_tags($request->input('buscarEmail')) . "%")
                    ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                    ->paginate(strip_tags($request->input('numPagina')));

                return [
                    'paginacion' => [
                        'total' => $listaResidente->total(), //'total'
                        'current_page' => $listaResidente->currentPage(), //'pagina_actual'
                        'per_page' => $listaResidente->perPage(), //'por_pagina'
                        'last_page' => $listaResidente->lastPage(), //'ultima_pagina'
                        'from' => $listaResidente->firstItem(), //'desde'
                        'to' => $listaResidente->lastItem(), //'a'
                    ],
                    'residente' => $listaResidente,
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
        //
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

                $residenteEdit = Residente::find($request->idResidente);
                $residenteEdit->id_usuario_edit   = Auth::user()->id_usuario;
                $residenteEdit->nombre            = strtoupper(strip_tags($request->input('nombreResidente')));
                $residenteEdit->apellido          = strtoupper(strip_tags($request->input('apellidoResidente')));
                $residenteEdit->telefono          = strtoupper(strip_tags($request->input('telefonoResidente')));
                $residenteEdit->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacionResidente')));
                $residenteEdit->direccion         = strtoupper(strip_tags($request->input('direccion')));
                $residenteEdit->tiene_vehiculo    = strtoupper(strip_tags($request->input('tieneVehiculoResidente')));
                $residenteEdit->cantidad_vehiculo = strip_tags($request->input('cantidadVehiculoResidente'));
                $residenteEdit->tiene_motocicleta = strtoupper(strip_tags($request->input('tieneMotocicletaResidente')));
                $residenteEdit->cantidad_motocicleta = strip_tags($request->input('cantidadMotocicletaResidente'));
                $residenteEdit->estado            = strtoupper(strip_tags($request->input('estadoResidente')));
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
