<template>
    <div>
        <div class="card mb-2">
            <div class="card-body">



                <fieldset class="border p-2 mb-2">
                    <legend></legend>


                    <div class="row">

                        <div class="col-12 col-sm-5 col-md-4 col-lg-4 mb-2">
                            <label for="">Nombre:</label>
                            <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaVisitante()"
                                v-model="buscarNombre">
                        </div>

                        <div class="col-12 col-sm-5 col-md-4 col-lg-4 mb-2">
                            <label for="">Apellido:</label>
                            <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaVisitante()"
                                v-model="buscarApellido">

                        </div>



                        <div class="col-sm-1 col-md-1 mb-2 text-center">

                            <button type="button" class="btn btn-primary btn-sm" @click="listaVisitante()"
                                data-bs-toggle="tooltip" data-bs-placement="top" title="Buscar">
                                <i class="fas fa-search" aria-hidden="true"></i>
                            </button>

                        </div>

                    </div>


                </fieldset>

            </div>
        </div>

        <div class="spinner-per">
            <div class="loader"></div>
        </div>

        <div class="card mb-2">
            <div class="card-body">
                <div class="row ">
                    <div class="col-sm-2 col-md-1 mb-2 text-center">
                        <label for="rol">Mostrar</label>
                    </div>

                    <div class="col-sm-2 col-md-2  col-lg-2 mb-2 text-center">
                        <select class="form-select" style=" font-size: 12px;height: 28px;" v-model="idMostrarPaginas"
                            @change="listaVisitante()">
                            <option :label="num.numero" v-for="num in this.numeroMostrarPaginas" :key="num.numero"
                                v-bind:value="num.numero">
                            </option>
                        </select>
                    </div>

                    <div class="col-sm-1 col-md-1 mb-2 text-center">
                        <label for="rol">registros.</label>
                    </div>

                    <div v-if="crearPermiso" class="col-sm-3 col-md-2 mb-2 ">

                        <button type="button" class="btn btn-success float-end btn-sm" data-bs-toggle="modal"
                            data-bs-target="#modalNuevoVisitante">
                            <i class="fas fa-plus" aria-hidden="true"></i>
                            Nuevo
                        </button>

                    </div>

                </div>



                <div class="table-responsive">
                    <table aria-describedby="mydesc"
                        class="table table-hover table-bordered table-striped table-sm table-md table-lg">
                        <thead class="text-center" style="font-weight: bold;">
                            <tr style="cursor: pointer">

                                <th style="width: 150px;" scope="col" v-if="editarPermiso || generarCodigoPermiso">#</th>
                                <th scope="col" @click="ordenarColumnaTabla('nombre')">Nombre
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'nombre' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>

                                <th scope="col" @click="ordenarColumnaTabla('apellido')">Apellido
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'apellido' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>

                                <th scope="col" @click="ordenarColumnaTabla('no_identificacion')">No. Identificación
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'no_identificacion' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>

                                <th scope="col" @click="ordenarColumnaTabla('no_placa')">No. Placa
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'no_placa' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('tipo')">Tipo
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'tipo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('comentario')">Comentario
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'comentario' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="item in this.arrayVisitante" :key="item.id">



                                <td style="width: 150px;" v-if="editarPermiso || generarCodigoPermiso">

                                    <button v-if="editarPermiso" type="button" class="btn btn-success btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#modalEditarVisitante"
                                        @click="informacionEditarVisitante(item)">
                                        <i class="fas fa-pen-square" aria-hidden="true"></i>
                                    </button>

                                    <button v-if="generarCodigoPermiso" type="button" class="btn btn-primary btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#modalGenerarCodigo"
                                        @click="informacionGenerarcodigo(item)">
                                        <i class="fa-solid fa-qrcode" aria-hidden="true"></i>
                                    </button>

                                </td>
                                <td v-text="item.nombre"></td>
                                <td v-text="item.apellido"></td>
                                <td v-text="item.no_identificacion"></td>
                                <td v-text="item.no_placa"></td>
                                <td v-text="item.tipo"></td>
                                <td v-text="item.comentario"></td>


                            </tr>

                        </tbody>

                        <tfoot v-if="this.paginacion.total == 0" class="text-center">
                            <tr>
                                <td style="font-weight: bold" colspan="15">
                                    <label for="" class="no-resul-table-per">No se encontraron resultados</label>
                                    <div class="text-center spinner-table-per">
                                        <div class="spinner-border" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        </tfoot>
                    </table>
                </div>



                <div class="row">
                    <div class="col-sm-6 col-md-6 text-left">

                        <label>Mostrando registros del <label
                                v-text="paginacion.from != null ? paginacion.from : 0"></label>
                            al <label v-text="paginacion.to != null ? paginacion.to : 0"></label> de un total de <label
                                v-text="paginacion.total"></label> registros</label>
                    </div>
                    <div class="col-sm-6 col-md-6 text-center">
                        <div class="row" style="display: table; margin: auto;">
                            <div class="col-sm-12 col-md-12 text-center">
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination pagination-sm">
                                        <li v-if="paginacion.current_page > 1" class="page-item">
                                            <a class="page-link" href="#"
                                                @click.prevent="cambiarPagina(paginacion.current_page - 1)"><span
                                                    aria-hidden="true">&laquo;</span></a>
                                        </li>
                                        <li v-for="page in pagesNumber" :key="page"
                                            v-bind:class="[page == isActived ? 'active' : '']" class="page-item">
                                            <a v-text="page" class="page-link" href="#"
                                                @click.prevent="cambiarPagina(page)">
                                            </a>
                                        </li>
                                        <li v-if="paginacion.current_page < paginacion.last_page" class="page-item">
                                            <a class="page-link" href="#"
                                                @click.prevent="cambiarPagina(paginacion.current_page + 1)"> <span
                                                    aria-hidden="true">&raquo;</span></a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>


    <!-- Modal Nuevo-->
    <div v-if="crearPermiso" class="modal fade" id="modalNuevoVisitante" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalNuevoVisitanteLabel">Nueva Visitante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        @click="borrarDatos()"></button>
                </div>
                <div class="modal-body">
                    <fieldset class="border p-2 mb-2">
                        <legend></legend>


                        <div class="row">

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">Nombre:</label>
                                <input type="text" class="form-control form-control-sm" v-model="nombre">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">Apellido:</label>
                                <input type="text" class="form-control form-control-sm" v-model="apellido">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">No. Placa:</label>
                                <input type="text" class="form-control form-control-sm" v-model="noPlaca">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">No. Identificación:</label>
                                <input type="text" class="form-control form-control-sm" v-model="noIdentificacion">
                            </div>

                        </div>


                        <div class="row">
                            <label for="floatingInputCodigo">Tipo:</label>
                            <div class="col-sm-12 col-md-12 mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio1" v-model="tipo" value="PEATONAL">
                                    <label class="form-check-label" for="inlineRadio1">PEATONAL</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio2" v-model="tipo" value="CARRO">
                                    <label class="form-check-label" for="inlineRadio2">CARRO</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio3" v-model="tipo" value="MOTO">
                                    <label class="form-check-label" for="inlineRadio3">MOTO</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-12 mb-2">
                                <label for="floatingInputCodigo">Comentario:</label>
                                <textarea class="form-control form-control-sm" name="nameComentario" id="idComentario"
                                    cols="30" rows="3" v-model="comentario"></textarea>
                            </div>
                        </div>

                    </fieldset>




                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        @click="borrarDatos()">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="guardarVisitante()">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar-->
    <div v-if="editarPermiso" class="modal fade" id="modalEditarVisitante" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarVisitanteLabel">Editar Visitante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        @click="borrarDatos()"></button>
                </div>
                <div class="modal-body">
                    <fieldset class="border p-2 mb-2">
                        <legend></legend>


                        <div class="row">

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">Nombre:</label>
                                <input type="text" class="form-control form-control-sm" v-model="nombre">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">Apellido:</label>
                                <input type="text" class="form-control form-control-sm" v-model="apellido">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">No. Placa:</label>
                                <input type="text" class="form-control form-control-sm" v-model="noPlaca">
                            </div>

                            <div class="col-sm-6 col-md-6 mb-2">
                                <label for="floatingInputCodigo">No. Identificación:</label>
                                <input type="text" class="form-control form-control-sm" v-model="noIdentificacion">
                            </div>

                        </div>


                        <div class="row">
                            <label for="floatingInputCodigo">Tipo:</label>
                            <div class="col-sm-12 col-md-12 mb-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio1" v-model="tipo" value="PEATONAL">
                                    <label class="form-check-label" for="inlineRadio1">PEATONAL</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio2" v-model="tipo" value="CARRO">
                                    <label class="form-check-label" for="inlineRadio2">CARRO</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="inlineRadioOptionstipoVisitante"
                                        id="inlineRadio3" v-model="tipo" value="MOTO">
                                    <label class="form-check-label" for="inlineRadio3">MOTO</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-12 col-md-12 mb-2">
                                <label for="floatingInputCodigo">Comentario:</label>
                                <textarea class="form-control form-control-sm" name="nameComentario" id="idComentario"
                                    cols="30" rows="3" v-model="comentario"></textarea>
                            </div>
                        </div>

                    </fieldset>




                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        @click="borrarDatos()">Cerrar</button>
                    <button type="button" class="btn btn-primary" @click="editarVisitante()">Guardar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Generar Código-->
    <div v-if="generarCodigoPermiso" class="modal fade" id="modalGenerarCodigo" data-bs-backdrop="static"
        data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalGenerarCodigoLabel">Generar Código Visitante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        @click="borrarDatos()"></button>
                </div>
                <div class="modal-body">
                    <fieldset class="border p-2 mb-2">
                        <legend></legend>


                        <div class="row">

                            <div class="col-sm-6 col-md-4 mb-2">
                                <label for="floatingInputCodigo">Fecha visita:</label>
                                <input type="datetime-local" class="form-control form-control-sm" v-model="fechaVisita">
                            </div>

                            <div class="col-sm-6 col-md-4 mb-2">
                                <label for="floatingInputCodigo">Código:</label>
                                <input type="text" class="form-control form-control-sm" v-model="codigo" disabled>
                            </div>

                            <div class="col-sm-6 col-md-4 mb-2">
                                <label for="floatingInputCodigo">Cantidad personas:</label>
                                <input type="number" class="form-control form-control-sm" v-model="cantidadPersonas">
                            </div>

                        </div>



                        <div class="row">
                            <div class="col-sm-12 col-md-12 mb-2">
                                <label for="floatingInputCodigo">Comentario:</label>
                                <textarea class="form-control form-control-sm" name="nameComentario" id="idComentario"
                                    cols="30" rows="2" v-model="comentarioGenCodigo"></textarea>
                            </div>


                            <div class="col-sm-4 col-md-4 mb-2">
                                <button type="button" class="btn btn-success float-end btn-sm"
                                    @click="guardarGenerarCodigo()">
                                    <i class="fas fa-plus" aria-hidden="true"></i>
                                    Guardar
                                </button>
                            </div>

                        </div>

                    </fieldset>


                    <fieldset class="border p-2 mb-2">
                        <legend></legend>

                        <div class="table-responsive">
                            <table aria-describedby="mydesc"
                                class="table table-hover table-bordered table-striped table-sm table-md table-lg">
                                <thead class="text-center" style="font-weight: bold;">
                                    <tr style="cursor: pointer">

                                        <th scope="col">#</th>
                                        <th scope="col">Fecha visita </th>
                                        <th scope="col">Código </th>
                                        <th scope="col">Cantidad persona </th>
                                        <th scope="col">Comentario </th>
                                        <th scope="col">Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr v-for="item in this.arrayCodigoVisitante" :key="item.id">



                                        <td>

                                            <button type="button" class="btn btn-danger btn-sm"
                                                @click="cambioEstadoCodigoVisitante(item)" v-if="item.estado == 'PENDIENTE INGRESAR'">
                                                <i class="fa-regular fa-circle-xmark" aria-hidden="true"></i>
                                            </button>


                                        </td>
                                        <td>
                                            <label for="">{{ item.fecha_visita }}</label>
                                            <br>
                                            <label v-if="item.vencido == 'SI' && item.estado == 'PENDIENTE INGRESAR'" for=""
                                                style="color: red;">VENCIDO</label>
                                        </td>
                                        <td v-text="item.codigo"></td>
                                        <td v-text="item.cantidad_personas"></td>
                                        <td v-text="item.comentario"></td>
                                        <td v-text="item.estado"></td>


                                    </tr>

                                </tbody>

                                <tfoot v-if="this.arrayCodigoVisitante.length == 0" class="text-center">
                                    <tr>
                                        <td style="font-weight: bold" colspan="15">
                                            <label for="" class="no-resul-table-per">No se encontraron resultados</label>
                                            <div class="text-center spinner-table-per">
                                                <div class="spinner-border" role="status">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                            </div>
                                        </td>

                                    </tr>
                                </tfoot>
                            </table>
                        </div>


                    </fieldset>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        @click="borrarDatos()">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        crearPermiso: {
            type: Boolean,
            default: false,
            required: true
        },
        editarPermiso: {
            type: Boolean,
            default: false,
            required: true
        },
        generarCodigoPermiso: {
            type: Boolean,
            default: false,
            required: true
        }

    },
    data() {
        return {
            idVisitante: "",
            nombre: "",
            apellido: "",
            noIdentificacion: "",
            noPlaca: "",
            tipo: "",
            comentario: "",

            arrayVisitante: [],

            fechaVisita: "",
            codigo: "",
            cantidadPersonas: "",
            comentarioGenCodigo: "",
            estado: "",
            arrayCodigoVisitante: [],

            //BUSCAR
            buscarNombre: "",
            buscarApellido: "",

            //ORDENAR ASCENDETE O DESCENDENTE
            ordenarColumna: "asc",
            datoOrdenar: "id_visitante",

            //estado que aparezca que esta cargando
            estado_cargando: false,

            //PAGINACION
            paginacion: {
                total: 0, //'total'
                current_page: 0, //'pagina_actual'
                per_page: 0, //'por_pagina'
                last_page: 0, //'ultima_pagina'
                from: 0, //'desde'
                to: 0 //'a'
            },
            offset: 3,
            idMostrarPaginas: 5,
            numeroMostrarPaginas: [{
                numero: 5
            },
            {
                numero: 10
            },
            {
                numero: 25
            },
            {
                numero: 50
            }
            ]
        }
    },
    //PARA LA PAGINACION
    computed: {
        isActived: function () {
            //alumnbrar o activar el numero en la pagina que estamos
            return this.paginacion.current_page;
        },
        pagesNumber: function () {
            //para calcular los elementos que van aparecer en la pantalla <1,2,3,4,5,...>
            if (!this.paginacion.to) {
                return [];
            }

            //----DESDE - FROM
            let from = this.paginacion.current_page - this.offset;
            if (from < 1) {
                from = 1;
            }

            //------HASTA - TO
            let to = from + this.offset * 2;
            if (to >= this.paginacion.last_page) {
                to = this.paginacion.last_page;
            }

            //----------------

            let pagesArray = [];

            while (from <= to) {
                pagesArray.push(from);
                from++;
            }

            return pagesArray;
        }
    },
    methods: {
        showAlertSwalMixin(icon, title, timer) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: timer,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
            Toast.fire({
                icon: icon,
                title: title,
            });
        },
        showAlertSwalFire(icon, title, timer) {
            Swal.fire({
                position: "center",
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: timer
            });
        },
        borrarDatos() {
            this.idVisitante = "";
            this.nombre = "";
            this.apellido = "";
            this.noIdentificacion = "";
            this.noPlaca = "";
            this.tipo = "";
            this.comentario = "";

            this.fechaVisita = "";
            this.codigo = "";
            this.cantidadPersonas = "";
            this.comentarioGenCodigo = "";
            this.arrayCodigoVisitante = [];

        },
        async listaVisitante(pagina) {
            $('.spinner-table-per').show();
            $(".no-resul-table-per").hide();
            try {
                const response = await axios.get(`/visitantes/listaVisitante?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarApellido=${this.buscarApellido}&buscarNombre=${this.buscarNombre}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

                if (response.data.success) {
                    this.arrayVisitante = response.data.visitante.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
                    this.paginacion = response.data.paginacion;
                } else {
                    //console.log(response.data.e)
                    this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Visitante] ', 3000);
                }
            } catch (error) {
                // console.log(error)
                this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Visitante]', 5000);
            } finally {
                $('.spinner-table-per').hide();
                $(".no-resul-table-per").show();
            }


        },
        cambiarPagina(pagina) {
            this.paginacion.current_page = pagina;
            this.listaVisitante(pagina);
        },
        ordenarColumnaTabla(dato) {
            let self = this;
            if (self.ordenarColumna == "asc") {
                self.ordenarColumna = "desc";
                self.datoOrdenar = dato;
                self.listaVisitante();
            } else if (self.ordenarColumna == "desc") {
                self.ordenarColumna = "asc";
                self.datoOrdenar = dato;
                self.listaVisitante();
            }
        },
        guardarVisitante() {
            let self = this;

            if (!self.nombre) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Nombre.', 3000);
            } else if (!self.apellido) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Apellido.', 3000);
            } else if (!self.noPlaca) {
                self.showAlertSwalMixin('error', 'Tiene que llenar No. Placa.', 3000);
            } else if (!self.noIdentificacion) {
                self.showAlertSwalMixin('error', 'Tiene que llenar No. Identificación.', 3000);
            } else if (!self.tipo) {
                self.showAlertSwalMixin('error', 'Tiene que seleccionar Tipo.', 3000);
            } else {

                $('.spinner-per').show(); //Load button clicked show spinner

                axios
                    .post("/visitantes/guardar", {

                        nombre: self.nombre,
                        apellido: self.apellido,
                        noPlaca: self.noPlaca,
                        tipo: self.tipo,
                        comentario: self.comentario,
                        noIdentificacion: self.noIdentificacion

                    })
                    .then(response => {
                        const { success } = response.data;
                        const { estado } = response.data;

                        //guardando datos
                        if (success) {
                            if (estado) {
                                self.showAlertSwalFire('success', 'Visitante Guardado con éxito.', 5000);
                                $("#modalNuevoVisitante").modal("toggle");
                                self.borrarDatos();
                                self.listaVisitante();
                            } else {
                                self.showAlertSwalFire('error', 'No puede realizar el proceso porque tiene pagos pendientes.', 5000);
                            }
                        } else {
                            //console.log(response.data.e)
                            self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Visitante]', 10000);

                        }
                    })
                    .catch(error => {
                        //console.log(error)
                        self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Visitante]', 10000);
                    })
                    .finally(() => {
                        $(".spinner-per").hide(); //Request is complete so hide spinner
                    });



            }
        },
        informacionEditarVisitante(item) {
            this.idVisitante = item.id_visitante;
            this.nombre = item.nombre;
            this.apellido = item.apellido;
            this.noPlaca = item.no_placa;
            this.tipo = item.tipo;
            this.comentario = item.comentario;
            this.noIdentificacion = item.no_identificacion;
        },
        editarVisitante() {
            let self = this;

            if (!self.nombre) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Nombre.', 3000);
            } else if (!self.apellido) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Apellido.', 3000);
            } else if (!self.noPlaca) {
                self.showAlertSwalMixin('error', 'Tiene que llenar No. Placa.', 3000);
            } else if (!self.noIdentificacion) {
                self.showAlertSwalMixin('error', 'Tiene que llenar No. Identificación.', 3000);
            } else if (!self.tipo) {
                self.showAlertSwalMixin('error', 'Tiene que seleccionar Tipo.', 3000);
            } else {

                $('.spinner-per').show(); //Load button clicked show spinner

                axios
                    .post("/visitantes/editar", {
                        idVisitante: self.idVisitante,
                        nombre: self.nombre,
                        apellido: self.apellido,
                        noPlaca: self.noPlaca,
                        tipo: self.tipo,
                        comentario: self.comentario,
                        noIdentificacion: self.noIdentificacion,

                    })
                    .then(response => {
                        const { success } = response.data;
                        const { estado } = response.data;

                        //guardando datos
                        if (success) {
                            if (estado) {
                                self.showAlertSwalFire('success', 'Visitante editado con éxito.', 5000);
                                $("#modalEditarVisitante").modal("toggle");
                                self.borrarDatos();
                                self.listaVisitante();
                            } else {
                                self.showAlertSwalFire('error', 'No puede realizar el proceso porque tiene pagos pendientes.', 5000);
                            }
                        } else {
                            //console.log(response.data.e)
                            self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editado Visitante]', 10000);

                        }
                    })
                    .catch(error => {
                        //console.log(error)
                        self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editado Visitante]', 10000);
                    })
                    .finally(() => {
                        $(".spinner-per").hide(); //Request is complete so hide spinner
                    });



            }
        },
        informacionGenerarcodigo(item) {
            let min = 0;
            let max = 9999;

            this.codigo = Math.floor(Math.random() * (max - min + 1) + min);

            this.idVisitante = item.id_visitante;
            this.listaCodigoVisitante(item.id_visitante);
        },
        async listaCodigoVisitante(id_visitante) {
            $('.spinner-table-per').show();
            $(".no-resul-table-per").hide();
            try {
                const response = await axios.get(`/visitantes/listaCodigoVisitante?idVisitante=${id_visitante}`);

                if (response.data.success) {
                    this.arrayCodigoVisitante = response.data.codigoVisitante.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA

                } else {
                    //   console.log(response.data.e)
                    this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Código Visitante] ', 3000);
                }
            } catch (error) {
                // console.log(error)
                this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Código Visitante]', 5000);
            } finally {
                $('.spinner-table-per').hide();
                $(".no-resul-table-per").show();
            }


        },
        guardarGenerarCodigo() {
            let self = this;

            if (!self.fechaVisita) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Fecha visita.', 3000);
            } else if (!self.codigo) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Código.', 3000);
            } else if (!self.cantidadPersonas) {
                self.showAlertSwalMixin('error', 'Tiene que llenar Cantidad personas.', 3000);
            } else if (!self.comentarioGenCodigo) {
                self.showAlertSwalMixin('error', 'Tiene que llenar comentario.', 3000);
            } else {

                $('.spinner-per').show(); //Load button clicked show spinner

                axios
                    .post("/visitantes/guardarCodigoVisitante", {
                        idVisitante: self.idVisitante,
                        fechaVisita: self.fechaVisita,
                        codigo: self.codigo,
                        cantidadPersonas: self.cantidadPersonas,
                        comentarioGenCodigo: self.comentarioGenCodigo,

                    })
                    .then(response => {
                        const { success } = response.data;
                        const { estado } = response.data;
                        //guardando datos
                        if (success) {
                            if (estado) {
                                self.showAlertSwalFire('success', 'Código Visitante Guardado con éxito.', 5000);

                                self.fechaVisita = "";
                                self.codigo = "";
                                self.cantidadPersonas = "";
                                self.comentarioGenCodigo = "";
                                self.listaCodigoVisitante(self.idVisitante);
                            } else {
                                self.showAlertSwalFire('error', 'No puede realizar el proceso porque tiene pagos pendientes.', 5000);
                            }

                        } else {
                            //console.log(response.data.e)
                            self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Código Visitante]', 10000);

                        }
                    })
                    .catch(error => {
                        //console.log(error)
                        self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Código Visitante]', 10000);
                    })
                    .finally(() => {
                        $(".spinner-per").hide(); //Request is complete so hide spinner
                    });



            }
        },
        cambioEstadoCodigoVisitante(item) {
            Swal.fire({
                title: '¿Está seguro que desea CERRAR?',
                text: "¡No podrá revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Si',
                cancelButtonText: 'No',
            }).then((result) => {
                if (result.isConfirmed) {
                    $('.spinner-per').show(); //Load button clicked show spinner
                    axios
                        .post("/visitantes/cambioEstadoCodigoVisitante", {
                            idCodigoVisitante: item.id_codigo_visitante
                        })
                        .then(response => {
                            const { success } = response.data;


                            //guardando datos
                            if (success) {
                                this.listaCodigoVisitante(this.idVisitante);
                                Swal.fire(
                                    'Cambio de estado!',
                                    'Cambio de estado con éxito.',
                                    'success'
                                )
                            } else {
                                //console.log(response.data.e)
                                this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar estado Código Visitante]', 10000);
                            }
                        })
                        .catch(error => {
                            // console.log(error)
                            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar estado Código Visitante]', 10000);
                        })
                        .finally(() => {
                            $(".spinner-per").hide(); //Request is complete so hide spinner
                        });



                }
            })
        },
    },
    mounted() {
        this.listaVisitante();

    }
}
</script>

<style scoped>
.form-control {
    text-transform: uppercase;
}
</style>