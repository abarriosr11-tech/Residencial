<template>
    <div>
        <div class="card mb-2">
            <div class="card-body">



                <fieldset class="border p-2 mb-2">
                    <legend></legend>


                    <div class="row">

                        <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-2">
                            <label for="">Visitante:</label>
                            <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaVisitante()"
                                v-model="buscarNombre">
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



                </div>



                <div class="table-responsive">
                    <table aria-describedby="mydesc"
                        class="table table-hover table-bordered table-striped table-sm table-md table-lg">
                        <thead class="text-center" style="font-weight: bold;">
                            <tr style="cursor: pointer">

                                <th style="width: 150px;" scope="col" v-if="cambiarEstadoPermiso">#</th>
                                <th scope="col" @click="ordenarColumnaTabla('fecha_visita')">Fecha Visita
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_visita' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>

                                <th scope="col" @click="ordenarColumnaTabla('codigo')">Código
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'codigo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>

                                <th scope="col" @click="ordenarColumnaTabla('visitante')">Visitante
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'visitante' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('fecha_entrada')">Fecha Entrada
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_entrada' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('fecha_salida')">Fecha Salida
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_salida' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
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
                                <th scope="col" @click="ordenarColumnaTabla('cantidad_personas')">Cantidad personas
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'cantidad_personas' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('tipo')">Tipo
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'tipo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('comentario_codigo')">Comentario
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'comentario_codigo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('estado')">Estado
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'estado' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                                <th scope="col" @click="ordenarColumnaTabla('residente')">Residente
                                    <i style="float: right;"
                                        v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'residente' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                        aria-hidden="true"></i>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-center">
                            <tr v-for="item in this.arrayCodigoVisitante" :key="item.id">



                                <td style="width: 150px;" v-if="cambiarEstadoPermiso">

                                    <button type="button" class="btn btn-success btn-sm"
                                        @click="cambioEstadoCodigoVisitanteEntrada(item)"
                                        v-if="item.estado == 'PENDIENTE INGRESAR' && item.vencido == 'NO' && cambiarEstadoPermiso">
                                        <i class="fa-solid fa-angles-left" aria-hidden="true"></i>
                                    </button>

                                    <button type="button" class="btn btn-danger btn-sm"
                                        @click="cambioEstadoCodigoVisitanteSalida(item)"
                                        v-if="item.estado == 'DENTRO DE RESIDENCIA' && cambiarEstadoPermiso">
                                        <i class="fa-solid fa-angles-right" aria-hidden="true"></i>
                                    </button>


                                </td>
                                <td>
                                    <label for="">{{ item.fecha_visita }}</label>
                                    <br>
                                    <label v-if="item.vencido == 'SI' && item.estado == 'PENDIENTE INGRESAR'" for=""
                                        style="color: red;">VENCIDO</label>
                                </td>
                                <td v-text="item.codigo"></td>
                                <td v-text="item.visitante"></td>
                                <td v-text="item.fecha_entrada"></td>
                                <td v-text="item.fecha_salida"></td>
                                <td v-text="item.no_identificacion"></td>
                                <td v-text="item.no_placa"></td>
                                <td v-text="item.cantidad_personas"></td>
                                <td v-text="item.tipo"></td>
                                <td v-text="item.comentario_codigo"></td>
                                <td v-text="item.estado"></td>
                                <td v-text="item.residente"></td>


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
</template>

<script>
export default {
    props: {

        cambiarEstadoPermiso: {
            type: Boolean,
            default: false,
            required: true
        }

    },
    data() {
        return {
            idCodigoVisitante: "",

            fechaVisita: "",
            codigo: "",
            cantidadPersonas: "",
            comentarioGenCodigo: "",
            estado: "",
            arrayCodigoVisitante: [],

            //BUSCAR
            buscarNombre: "",

            //ORDENAR ASCENDETE O DESCENDENTE
            ordenarColumna: "asc",
            datoOrdenar: "estado",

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
        borrarDatos() {
            this.idVisitante = "";


        },
        async listaVisitante(pagina) {
            $('.spinner-table-per').show();
            $(".no-resul-table-per").hide();
            try {
                const response = await axios.get(`/vervisitantes/listaVerCodigoVisitante?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarNombre=${this.buscarNombre}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

                if (response.data.success) {
                    this.arrayCodigoVisitante = response.data.verVisitante.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
                    this.paginacion = response.data.paginacion;
                } else {
                    //console.log(response.data.e)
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
        cambioEstadoCodigoVisitanteEntrada(item) {
            Swal.fire({
                title: '¿Está seguro de que el visitante entro en la residencia?',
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
                        .post("/visitantes/cambioEstadoCodigoVisitanteEntrada", {
                            idCodigoVisitante: item.id_codigo_visitante
                        })
                        .then(response => {
                            const { success } = response.data;


                            //guardando datos
                            if (success) {
                                this.listaVisitante(this.idVisitante);
                                Swal.fire(
                                    'Cambio de estado!',
                                    'Cambio de estado con éxito.',
                                    'success'
                                )
                            } else {
                                //console.log(response.data.e)
                                this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar estado Entrada]', 10000);
                            }
                        })
                        .catch(error => {
                            // console.log(error)
                            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar estado Entrado]', 10000);
                        })
                        .finally(() => {
                            $(".spinner-per").hide(); //Request is complete so hide spinner
                        });



                }
            })
        },
        cambioEstadoCodigoVisitanteSalida(item) {
            Swal.fire({
                title: '¿Está seguro de que el visitante salió de la residencia?',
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
                        .post("/visitantes/cambioEstadoCodigoVisitanteSalida", {
                            idCodigoVisitante: item.id_codigo_visitante
                        })
                        .then(response => {
                            const { success } = response.data;


                            //guardando datos
                            if (success) {
                                this.listaVisitante(this.idVisitante);
                                Swal.fire(
                                    'Cambio de estado!',
                                    'Cambio de estado con éxito.',
                                    'success'
                                )
                            } else {
                                //console.log(response.data.e)
                                this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar estado Salida]', 10000);
                            }
                        })
                        .catch(error => {
                            // console.log(error)
                            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar estado Salida]', 10000);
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