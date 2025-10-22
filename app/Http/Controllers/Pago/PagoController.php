<?php

namespace App\Http\Controllers\Pago;

use App\Http\Controllers\Controller;
use App\Models\Pago\Pago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{

    private $dateTimeSave;
    private $messageSuccessFalse;
    private $messageSuccessTrue;


    public function __construct()
    {
        date_default_timezone_set('America/Guatemala');

        $this->middleware('auth');
        $this->middleware('permission:pagos-acceso', ['only' => ['index', 'listaPago', 'listUsuario',  'store', 'update']]);
        $this->middleware('permission:pagos-crear', ['only' => ['store',]]);
        $this->middleware('permission:pagos-editar', ['only' => ['update',]]);
        $this->middleware('permission:pagos-eliminar', ['only' => ['destroy',]]);

        $this->dateTimeSave = date('Y-m-d H:i:s', strtotime(date('Y-m-d h:i:s A')));
        $this->messageSuccessFalse = response()->json(['success' => false]);
        $this->messageSuccessTrue = response()->json(['success' => true]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pago.index');
    }

    public function listaPago(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                if (Auth::user()->tipo_usuario == "USUARIO" || Auth::user()->tipo_usuario == "GARITA") {
                    $listaPago = DB::table('vw_gen_pago')
                        ->where('fecha_pago', 'LIKE', "%" . strip_tags($request->input('buscarFechaPago')) . "%")
                        ->where('usuario', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                        ->where('no_recibo', 'LIKE', "%" . strip_tags($request->input('buscarRecibo')) . "%")
                        ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                        ->paginate(strip_tags($request->input('numPagina')));
                } else {
                    $listaPago = DB::table('vw_gen_pago')
                        ->where('id_usuario', '=', Auth::user()->id_usuario)
                        ->where('fecha_pago', 'LIKE', "%" . strip_tags($request->input('buscarFechaPago')) . "%")
                        ->where('usuario', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                        ->where('no_recibo', 'LIKE', "%" . strip_tags($request->input('buscarRecibo')) . "%")
                        ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                        ->paginate(strip_tags($request->input('numPagina')));
                }


                return [
                    'paginacion' => [
                        'total' => $listaPago->total(), //'total'
                        'current_page' => $listaPago->currentPage(), //'pagina_actual'
                        'per_page' => $listaPago->perPage(), //'por_pagina'
                        'last_page' => $listaPago->lastPage(), //'ultima_pagina'
                        'from' => $listaPago->firstItem(), //'desde'
                        'to' => $listaPago->lastItem(), //'a'
                    ],
                    'pago' => $listaPago,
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

    public function listUsuario(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listUsuario = DB::table('vw_aut_usuario')
                    ->select('id_usuario', 'nombre_completo')
                    ->where('tipo_usuario', 'EXTERNO')
                    ->orWhere('tipo_usuario', 'RESIDENTE')
                    ->where('estado', '=', 'ACTIVO')
                    ->get();

                return [
                    'usuario' => $listUsuario,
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

                $regPago = new Pago();
                $regPago->id_usuario     = strip_tags($request->input('idUsuario'));
                $regPago->id_usuario_reg = Auth::user()->id_usuario;
                $regPago->fecha_pago     = strip_tags($request->input('fechaPago'));
                $regPago->fecha_inicio   = strip_tags($request->input('fechaInicio'));
                $regPago->fecha_final    = strip_tags($request->input('fechaFin'));
                $regPago->no_recibo      = strip_tags($request->input('noRecibo'));
                $regPago->precio         = strip_tags($request->input('precio'));
                $regPago->comentario     = strip_tags($request->input('comentario'));
                $regPago->created_at     = $this->dateTimeSave;
                $regPago->save();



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

                $editPago = Pago::find($request->idPago);
                $editPago->id_usuario       = strip_tags($request->input('idUsuario'));
                $editPago->id_usuario_edit  = Auth::user()->id_usuario;
                $editPago->fecha_pago       = strip_tags($request->input('fechaPago'));
                $editPago->fecha_inicio     = strip_tags($request->input('fechaInicio'));
                $editPago->fecha_final      = strip_tags($request->input('fechaFin'));
                $editPago->no_recibo        = strip_tags($request->input('noRecibo'));
                $editPago->precio           = strip_tags($request->input('precio'));
                $editPago->comentario       = strip_tags($request->input('comentario'));
                $editPago->updated_at       = $this->dateTimeSave;
                $editPago->save();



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
    public function destroy(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $eliminarPago = Pago::find($request->input('idPago'));
                $eliminarPago->delete();

                return $this->messageSuccessTrue;
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }
}
