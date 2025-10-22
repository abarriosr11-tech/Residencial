<?php

namespace App\Http\Controllers\Configuracion;

use App\Http\Controllers\Controller;
use App\Models\Residente\Residente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{

    private $dateTimeSave;
    private $messageSuccessFalse;
    private $messageSuccessTrue;


    public function __construct()
    {
        date_default_timezone_set('America/Guatemala');


        $this->middleware('auth');
        $this->middleware('permission:usuario-acceso', ['only' => ['index', 'listaUsuario', 'listaRoles',  'store', 'update']]);
        $this->middleware('permission:user-crear', ['only' => ['store',]]);
        $this->middleware('permission:user-editar', ['only' => ['update',]]);

        $this->dateTimeSave = date('Y-m-d H:i:s', strtotime(date('Y-m-d h:i:s A')));
        $this->messageSuccessFalse = response()->json(['success' => false]);
        $this->messageSuccessTrue = response()->json(['success' => true]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('usuario.index');
    }

    public function listaUsuario(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaUsuario = DB::table('vw_aut_usuario')
                    ->where('nombre', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                    ->where('apellido', 'LIKE', "%" . strip_tags($request->input('buscarApellido')) . "%")
                    ->where('email', 'LIKE', "%" . strip_tags($request->input('buscarEmail')) . "%")
                    ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                    ->paginate(strip_tags($request->input('numPagina')));

                return [
                    'paginacion' => [
                        'total' => $listaUsuario->total(), //'total'
                        'current_page' => $listaUsuario->currentPage(), //'pagina_actual'
                        'per_page' => $listaUsuario->perPage(), //'por_pagina'
                        'last_page' => $listaUsuario->lastPage(), //'ultima_pagina'
                        'from' => $listaUsuario->firstItem(), //'desde'
                        'to' => $listaUsuario->lastItem(), //'a'
                    ],
                    'usuario' => $listaUsuario,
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

    public function listaRoles(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $listaRoles = DB::table('aut_rol')
                    ->select('id as id_rol', 'name as rol')
                    ->get();

                return [
                    'rol' => $listaRoles,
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

    public function encontrarCorreoUsuario(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {
                $encontrarCorreoUsuario = DB::table('aut_usuario')
                    ->where([['email', '=', strtolower(strip_tags($request->input('email')))]])
                    ->get();

                return [
                    'encontrarCorreo' => $encontrarCorreoUsuario,
                    'success' => true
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

                $usuario = new User();
                $usuario->id_usuario_reg    = Auth::user()->id_usuario;
                $usuario->username          = strtoupper(strip_tags($request->input('username')));
                $usuario->nombre            = strtoupper(strip_tags($request->input('nombre')));
                $usuario->apellido          = strtoupper(strip_tags($request->input('apellido')));
                $usuario->tipo_usuario      = strtoupper(strip_tags($request->input('tipoUsuario')));
                $usuario->email             = strtolower(strip_tags($request->input('email')));
                $usuario->password          = Hash::make($request->pass);
                $usuario->recibir_email_incidencia      = strtoupper(strip_tags($request->input('recibirEmailIncidencia')));                
                $usuario->estado            = 'ACTIVO';
                $usuario->created_at        = $this->dateTimeSave;
                $usuario->save();

                DB::table('aut_usuario_rol')->insert([
                    'role_id' =>  strip_tags($request->input('idRol')),
                    'model_type' => 'App\Models\User',
                    'id_usuario' =>  $usuario->id_usuario,
                    'created_at' => $this->dateTimeSave
                ]);

                if (strtoupper(strip_tags($request->input('tipoUsuario'))) == 'RESIDENTE') {
                    $guardarResidente = new Residente();
                    $guardarResidente->id_usuario        = $usuario->id_usuario;
                    $guardarResidente->id_usuario_reg    = Auth::user()->id_usuario;
                    $guardarResidente->nombre            = strtoupper(strip_tags($request->input('nombreResidente')));
                    $guardarResidente->apellido          = strtoupper(strip_tags($request->input('apellidoResidente')));
                    $guardarResidente->telefono          = strtoupper(strip_tags($request->input('telefonoResidente')));
                    $guardarResidente->no_identificacion = strtoupper(strip_tags($request->input('noIdentificacionResidente')));
                    $guardarResidente->direccion        = strtoupper(strip_tags($request->input('direccion')));
                    $guardarResidente->tiene_vehiculo    = strtoupper(strip_tags($request->input('tieneVehiculoResidente')));
                    $guardarResidente->cantidad_vehiculo = strip_tags($request->input('cantidadVehiculoResidente'));
                    $guardarResidente->tiene_motocicleta = strtoupper(strip_tags($request->input('tieneMotocicletaResidente')));
                    $guardarResidente->cantidad_motocicleta = strip_tags($request->input('cantidadMotocicletaResidente'));
                    $guardarResidente->estado            = strtoupper(strip_tags($request->input('estadoResidente')));
                    $guardarResidente->created_at        = $this->dateTimeSave;
                    $guardarResidente->save();
                }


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

                $usuarioEdit = User::find($request->idUsuario);
                $usuarioEdit->id_usuario_edit   = Auth::user()->id_usuario;
                $usuarioEdit->username          = strtoupper(strip_tags($request->input('username')));
                $usuarioEdit->nombre            = strtoupper(strip_tags($request->input('nombre')));
                $usuarioEdit->apellido          = strtoupper(strip_tags($request->input('apellido')));
                $usuarioEdit->tipo_usuario      = strtoupper(strip_tags($request->input('tipoUsuario')));
                $usuarioEdit->email             = strtolower(strip_tags($request->input('email')));
                $usuarioEdit->recibir_email_incidencia      = strtoupper(strip_tags($request->input('recibirEmailIncidencia')));
                $usuarioEdit->estado            = strtoupper(strip_tags($request->input('estado')));
                $usuarioEdit->updated_at        = $this->dateTimeSave;
                $usuarioEdit->save();

                DB::table('aut_usuario_rol')
                    ->where('id_usuario', '=', strip_tags($request->input('idUsuario')))
                    ->update(
                        [
                            'role_id' =>       strip_tags($request->input('idRol')),
                            'updated_at' => $this->dateTimeSave,
                        ]
                    );


                return $this->messageSuccessTrue;
            } catch (\Exception $e) {

                return [
                    'e' => $e->getMessage(),
                    'success'  => false
                ];
            }
        }
    }

    public function updatePass(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $usuarioEditPass = User::find(strip_tags($request->input('idUsuario')));
                $usuarioEditPass->id_usuario_edit = Auth::user()->id_usuario;
                $usuarioEditPass->password = Hash::make($request->pass);
                $usuarioEditPass->updated_at = $this->dateTimeSave;
                $usuarioEditPass->save();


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
