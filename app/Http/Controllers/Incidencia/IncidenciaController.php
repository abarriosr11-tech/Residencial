<?php

namespace App\Http\Controllers\Incidencia;

use App\Http\Controllers\Controller;
use App\Models\Adjunto\Adjunto;
use App\Models\Incidencia\Incidencia;
use Illuminate\Http\Request;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class IncidenciaController extends Controller
{

    private $dateTimeSave;
    private $messageSuccessFalse;
    private $messageSuccessTrue;


    public function __construct()
    {
        date_default_timezone_set('America/Guatemala');

        $this->middleware('auth');
        $this->middleware('permission:incidencias-acceso', ['only' => ['index', 'listaIncidencia',   'store', 'update']]);
        $this->middleware('permission:incidencias-crear', ['only' => ['store',]]);
        $this->middleware('permission:incidencias-editar', ['only' => ['update',]]);
        $this->middleware('permission:incidencias-cambio-estado', ['only' => ['editEstadoIncidencia',]]);

        $this->dateTimeSave = date('Y-m-d H:i:s', strtotime(date('Y-m-d h:i:s A')));
        $this->messageSuccessFalse = response()->json(['success' => false]);
        $this->messageSuccessTrue = response()->json(['success' => true]);
    }



    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('incidencia.index');
    }

    public function listaIncidencia(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                if (Auth::user()->tipo_usuario == "USUARIO" || Auth::user()->tipo_usuario == "GARITA") {
                    $listaIncidencia = DB::table('vw_gen_incidencia')
                        ->where('asunto', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                        ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                        ->paginate(strip_tags($request->input('numPagina')));
                } else {
                    $listaIncidencia = DB::table('vw_gen_incidencia')
                        ->where('id_usuario', '=', Auth::user()->id_usuario)
                        ->where('asunto', 'LIKE', "%" . strip_tags($request->input('buscarNombre')) . "%")
                        ->orderBy(strip_tags($request->input('datoOrdenar')), strip_tags($request->input('ordenar')))
                        ->paginate(strip_tags($request->input('numPagina')));
                }


                return [
                    'paginacion' => [
                        'total' => $listaIncidencia->total(), //'total'
                        'current_page' => $listaIncidencia->currentPage(), //'pagina_actual'
                        'per_page' => $listaIncidencia->perPage(), //'por_pagina'
                        'last_page' => $listaIncidencia->lastPage(), //'ultima_pagina'
                        'from' => $listaIncidencia->firstItem(), //'desde'
                        'to' => $listaIncidencia->lastItem(), //'a'
                    ],
                    'incidencia' => $listaIncidencia,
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
                        $regIncidencia = new Incidencia();
                        $regIncidencia->id_usuario_reg  = Auth::user()->id_usuario;
                        $regIncidencia->fecha           = strtoupper(strip_tags($request->input('fecha')));
                        $regIncidencia->asunto          = strtoupper(strip_tags($request->input('asunto')));
                        $regIncidencia->descripcion     = strip_tags($request->input('descripcion'));
                        $regIncidencia->estado          = 'ABIERTO';
                        $regIncidencia->created_at      = $this->dateTimeSave;
                        $regIncidencia->save();


                        if ($request->hasFile('files')) {
                            $files = $request->file('files');

                            foreach ($files as $index => $file) {
                                $fileName = $file->getClientOriginalName();
                                $directory = "files/" . strip_tags($regIncidencia->id_incidencia) . "/";

                                if (!Storage::exists($directory)) {
                                    storage::makeDirectory($directory);
                                }

                                $file->storeAs($directory, $fileName);

                                // Guardar la información del archivo en la base de datos
                                $fileMimetype = $file->getClientMimeType();


                                $regAdjunto = new Adjunto();
                                $regAdjunto->id_usuario_reg = Auth::user()->id_usuario;
                                $regAdjunto->file_mimetype  = $fileMimetype;
                                $regAdjunto->file_filename  = $fileName;
                                $regAdjunto->route          = $directory;
                                $regAdjunto->created_at     = $this->dateTimeSave;
                                $regAdjunto->save();


                                $IncidenciaEdit = Incidencia::find($regIncidencia->id_incidencia);
                                $IncidenciaEdit->id_cat_adjunto            = $regAdjunto->id_cat_adjunto;
                                $IncidenciaEdit->save();
                            }
                        }



                        $arrayUsuario = DB::table('aut_usuario')
                            ->select('email')
                            ->where('recibir_email_incidencia', '=', 'SI')
                            ->where('estado', '=', 'ACTIVO')
                            ->get();


                        foreach (($arrayUsuario) as $item) {


                            $email =  strval($item->email);

                            Mail::send('incidencia.email_nueva_incidencia', [
                                'fecha' =>  strtoupper(strip_tags($request->input('fecha'))),
                                'asunto' =>  strtoupper(strip_tags($request->input('asunto'))),
                                'descripcion' =>  strtoupper(strip_tags($request->input('descripcion'))),
                            ], function (Message $message) use ($email) {
                                $message->to($email)
                                    ->from(env('MAIL_USERNAME'), 'Residencial')
                                    ->subject('Alerta Incidencia');
                            });
                        }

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
                    $regIncidencia = new Incidencia();
                    $regIncidencia->id_usuario_reg  = Auth::user()->id_usuario;
                    $regIncidencia->fecha           = strtoupper(strip_tags($request->input('fecha')));
                    $regIncidencia->asunto          = strtoupper(strip_tags($request->input('asunto')));
                    $regIncidencia->descripcion     = strip_tags($request->input('descripcion'));
                    $regIncidencia->estado          = 'ABIERTO';
                    $regIncidencia->created_at      = $this->dateTimeSave;
                    $regIncidencia->save();


                    if ($request->hasFile('files')) {
                        $files = $request->file('files');

                        foreach ($files as $index => $file) {
                            $fileName = $file->getClientOriginalName();
                            $directory = "files/" . strip_tags($regIncidencia->id_incidencia) . "/";

                            if (!Storage::exists($directory)) {
                                storage::makeDirectory($directory);
                            }

                            $file->storeAs($directory, $fileName);

                            // Guardar la información del archivo en la base de datos
                            $fileMimetype = $file->getClientMimeType();


                            $regAdjunto = new Adjunto();
                            $regAdjunto->id_usuario_reg = Auth::user()->id_usuario;
                            $regAdjunto->file_mimetype  = $fileMimetype;
                            $regAdjunto->file_filename  = $fileName;
                            $regAdjunto->route          = $directory;
                            $regAdjunto->created_at     = $this->dateTimeSave;
                            $regAdjunto->save();


                            $IncidenciaEdit = Incidencia::find($regIncidencia->id_incidencia);
                            $IncidenciaEdit->id_cat_adjunto            = $regAdjunto->id_cat_adjunto;
                            $IncidenciaEdit->save();
                        }
                    }



                    $arrayUsuario = DB::table('aut_usuario')
                        ->select('email')
                        ->where('recibir_email_incidencia', '=', 'SI')
                        ->where('estado', '=', 'ACTIVO')
                        ->get();


                    foreach (($arrayUsuario) as $item) {


                        $email =  strval($item->email);

                        Mail::send('incidencia.email_nueva_incidencia', [
                            'fecha' =>  strtoupper(strip_tags($request->input('fecha'))),
                            'asunto' =>  strtoupper(strip_tags($request->input('asunto'))),
                            'descripcion' =>  strtoupper(strip_tags($request->input('descripcion'))),
                        ], function (Message $message) use ($email) {
                            $message->to($email)
                                ->from(env('MAIL_USERNAME'), 'Residencial')
                                ->subject('Alerta Incidencia');
                        });
                    }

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

    public function downloadFile(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {
                $name = strip_tags($request->input('name'));
                $route = strip_tags($request->input('route'));
                $filePath = $route . $name;

                if (Storage::exists($filePath)) {
                    return Storage::download($filePath, $name);
                } else {
                    abort(404, 'El archivo no existe');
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
                        $regIncidencia = Incidencia::find($request->idIncidencia);
                        $regIncidencia->id_usuario_edit  = Auth::user()->id_usuario;
                        $regIncidencia->fecha           = strtoupper(strip_tags($request->input('fecha')));
                        $regIncidencia->asunto          = strtoupper(strip_tags($request->input('asunto')));
                        $regIncidencia->descripcion     = strip_tags($request->input('descripcion'));
                        $regIncidencia->estado          = 'ABIERTO';
                        $regIncidencia->updated_at      = $this->dateTimeSave;
                        $regIncidencia->save();


                        if ($request->hasFile('files')) {


                            $IncidenciaEdiAdjunto = Incidencia::find($request->idIncidencia);
                            $IncidenciaEdiAdjunto->id_cat_adjunto            = NULL;
                            $IncidenciaEdiAdjunto->save();

                            if (!empty($request->input('idCatAdjunto'))) {
                                $destroyAdjunto = Adjunto::find($request->input('idCatAdjunto'));
                                $destroyAdjunto->delete();
                            }


                            $files = $request->file('files');

                            foreach ($files as $index => $file) {
                                $fileName = $file->getClientOriginalName();
                                $directory = "files/" . strip_tags($regIncidencia->id_incidencia) . "/";

                                if (!Storage::exists($directory)) {
                                    storage::makeDirectory($directory);
                                }

                                $file->storeAs($directory, $fileName);

                                // Guardar la información del archivo en la base de datos
                                $fileMimetype = $file->getClientMimeType();


                                $regAdjunto = new Adjunto();
                                $regAdjunto->id_usuario_reg = Auth::user()->id_usuario;
                                $regAdjunto->file_mimetype  = $fileMimetype;
                                $regAdjunto->file_filename  = $fileName;
                                $regAdjunto->route          = $directory;
                                $regAdjunto->created_at     = $this->dateTimeSave;
                                $regAdjunto->save();


                                $IncidenciaEdit = Incidencia::find($regIncidencia->id_incidencia);
                                $IncidenciaEdit->id_cat_adjunto            = $regAdjunto->id_cat_adjunto;
                                $IncidenciaEdit->save();
                            }
                        }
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
                    $regIncidencia = Incidencia::find($request->idIncidencia);
                    $regIncidencia->id_usuario_edit  = Auth::user()->id_usuario;
                    $regIncidencia->fecha           = strtoupper(strip_tags($request->input('fecha')));
                    $regIncidencia->asunto          = strtoupper(strip_tags($request->input('asunto')));
                    $regIncidencia->descripcion     = strip_tags($request->input('descripcion'));
                    $regIncidencia->estado          = 'ABIERTO';
                    $regIncidencia->updated_at      = $this->dateTimeSave;
                    $regIncidencia->save();


                    if ($request->hasFile('files')) {


                        $IncidenciaEdiAdjunto = Incidencia::find($request->idIncidencia);
                        $IncidenciaEdiAdjunto->id_cat_adjunto            = NULL;
                        $IncidenciaEdiAdjunto->save();

                        if (!empty($request->input('idCatAdjunto'))) {
                            $destroyAdjunto = Adjunto::find($request->input('idCatAdjunto'));
                            $destroyAdjunto->delete();
                        }


                        $files = $request->file('files');

                        foreach ($files as $index => $file) {
                            $fileName = $file->getClientOriginalName();
                            $directory = "files/" . strip_tags($regIncidencia->id_incidencia) . "/";

                            if (!Storage::exists($directory)) {
                                storage::makeDirectory($directory);
                            }

                            $file->storeAs($directory, $fileName);

                            // Guardar la información del archivo en la base de datos
                            $fileMimetype = $file->getClientMimeType();


                            $regAdjunto = new Adjunto();
                            $regAdjunto->id_usuario_reg = Auth::user()->id_usuario;
                            $regAdjunto->file_mimetype  = $fileMimetype;
                            $regAdjunto->file_filename  = $fileName;
                            $regAdjunto->route          = $directory;
                            $regAdjunto->created_at     = $this->dateTimeSave;
                            $regAdjunto->save();


                            $IncidenciaEdit = Incidencia::find($regIncidencia->id_incidencia);
                            $IncidenciaEdit->id_cat_adjunto            = $regAdjunto->id_cat_adjunto;
                            $IncidenciaEdit->save();
                        }
                    }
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

    public function editEstadoIncidencia(Request $request)
    {
        if (!$request->ajax()) {
            return redirect('/');
        } else {
            try {

                $regIncidencia = Incidencia::find($request->idIncidencia);
                $regIncidencia->id_usuario_edit = Auth::user()->id_usuario;
                $regIncidencia->estado          = strip_tags($request->input('estado'));
                $regIncidencia->comentario      = strip_tags($request->input('comentario'));
                $regIncidencia->fecha_cierre    = $this->dateTimeSave;
                $regIncidencia->updated_at      = $this->dateTimeSave;
                $regIncidencia->save();


                if (strip_tags($request->input('estado')) == 'CERRADO') {

                    $arrayUsuario = DB::table('aut_usuario')
                        ->select('email')
                        ->where('recibir_email_incidencia', '=', 'SI')
                        ->where('estado', '=', 'ACTIVO')
                        ->get();


                    foreach (($arrayUsuario) as $item) {


                        $email =  strval($item->email);

                        Mail::send('incidencia.email_cierre_incidencia', [
                            'fecha' =>  strtoupper(strip_tags($request->input('fecha'))),
                            'asunto' =>  strtoupper(strip_tags($request->input('asunto'))),
                            'descripcion' =>  strtoupper(strip_tags($request->input('descripcion'))),
                            'comentario' =>  strtoupper(strip_tags($request->input('comentario'))),
                            'fecha_cierre' => $this->dateTimeSave,
                        ], function (Message $message) use ($email) {
                            $message->to($email)
                                ->from(env('MAIL_USERNAME'), 'Residencial')
                                ->subject('Incidencia cerrada');
                        });
                    }

                    $emailDos =  strip_tags($request->input('email'));

                    Mail::send('incidencia.email_cierre_incidencia', [
                        'fecha' =>  strtoupper(strip_tags($request->input('fecha'))),
                        'asunto' =>  strtoupper(strip_tags($request->input('asunto'))),
                        'descripcion' =>  strtoupper(strip_tags($request->input('descripcion'))),
                        'comentario' =>  strtoupper(strip_tags($request->input('comentario'))),
                        'fecha_cierre' => $this->dateTimeSave,
                    ], function (Message $message) use ($emailDos) {
                        $message->to($emailDos)
                            ->from(env('MAIL_USERNAME'), 'Residencial')
                            ->subject('Incidencia cerrada');
                    });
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
