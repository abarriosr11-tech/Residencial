<template>
       <div>
              <div class="card mb-2">
                     <div class="card-body">



                            <fieldset class="border p-2 mb-2">
                                   <legend></legend>


                                   <div class="row">

                                          <div class="col-12 col-sm-5 col-md-4 col-lg-4 mb-2">
                                                 <label for="">Asunto:</label>
                                                 <input type="text" class="form-control form-control-sm"
                                                        v-on:keyup.enter="listaIncidencia()" v-model="buscarNombre">
                                          </div>


                                          <div class="col-sm-1 col-md-1 mb-2 text-center">

                                                 <button type="button" class="btn btn-primary btn-sm"
                                                        @click="listaIncidencia()" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Buscar">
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
                                          <select class="form-select" style=" font-size: 12px;height: 28px;"
                                                 v-model="idMostrarPaginas" @change="listaIncidencia()">
                                                 <option :label="num.numero" v-for="num in this.numeroMostrarPaginas"
                                                        :key="num.numero" v-bind:value="num.numero">
                                                 </option>
                                          </select>
                                   </div>

                                   <div class="col-sm-1 col-md-1 mb-2 text-center">
                                          <label for="rol">registros.</label>
                                   </div>

                                   <div v-if="crearPermiso" class="col-sm-3 col-md-2 mb-2 ">

                                          <button type="button" class="btn btn-success float-end btn-sm" data-bs-toggle="modal"
                                                 data-bs-target="#modalNuevaIncidencia">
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

                                                        <th style="width: 150px;" scope="col">#</th>
                                                        <th scope="col" @click="ordenarColumnaTabla('id_incidencia')">No.
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'id_incidencia' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>

                                                        <th scope="col" @click="ordenarColumnaTabla('fecha')">Fecha
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>

                                                        <th scope="col" @click="ordenarColumnaTabla('asunto')">Asunto
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'asunto' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>

                                                        <th scope="col" @click="ordenarColumnaTabla('descripcion')">Descripción
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'descripcion' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>
                                                        <th scope="col" @click="ordenarColumnaTabla('estado')">Estado
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'estado' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>
                                                        <th scope="col" @click="ordenarColumnaTabla('comentario')">Comentario
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'comentario' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>
                                                        <th scope="col" @click="ordenarColumnaTabla('usuario_creo')">Usuario Creo
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'usuario_creo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>
                                                        <th scope="col" @click="ordenarColumnaTabla('telefono')">Teléfono
                                                               <i style="float: right;"
                                                                      v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'telefono' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                                                                      aria-hidden="true"></i>
                                                        </th>
                                                 </tr>
                                          </thead>
                                          <tbody class="text-center">
                                                 <tr v-for="item in this.arrayIncidencia" :key="item.id">



                                                        <td style="width: 150px;">

                                                               <button v-if="editarPermiso" type="button"
                                                                      class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                                      data-bs-target="#modalEditarIncidencia"
                                                                      @click="informacionEditarIncidencia(item)">
                                                                      <i class="fas fa-pen-square" aria-hidden="true"></i>
                                                               </button>

                                                               <button type="button" class="btn btn-primary btn-sm"
                                                                      @click="downloadFile(item)" v-if="item.id_cat_adjunto">
                                                                      <i class="fa-solid fa-cloud-arrow-down"
                                                                             aria-hidden="true"></i>
                                                               </button>

                                                               <button v-if="cambioEstadoPermiso" type="button"
                                                                      class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                                      data-bs-target="#modalEditarEstadoIncidencia"
                                                                      @click="informacionEditarIncidencia(item)">
                                                                      <i class="fa-solid fa-file-pen" aria-hidden="true"></i>
                                                               </button>

                                                        </td>
                                                        <td v-text="item.id_incidencia"></td>
                                                        <td v-text="item.fecha"></td>
                                                        <td v-text="item.asunto"></td>
                                                        <td v-text="item.descripcion"></td>
                                                        <td v-text="item.estado"></td>
                                                        <td v-text="item.comentario"></td>
                                                        <td v-text="item.usuario_creo"></td>
                                                        <td v-text="item.telefono"></td>


                                                 </tr>

                                          </tbody>

                                          <tfoot v-if="this.paginacion.total == 0" class="text-center">
                                                 <tr>
                                                        <td style="font-weight: bold" colspan="15">
                                                               <label for="" class="no-resul-table-per">No se encontraron
                                                                      resultados</label>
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
                                                 al <label v-text="paginacion.to != null ? paginacion.to : 0"></label> de un
                                                 total de <label v-text="paginacion.total"></label> registros</label>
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
                                                                             v-bind:class="[page == isActived ? 'active' : '']"
                                                                             class="page-item">
                                                                             <a v-text="page" class="page-link" href="#"
                                                                                    @click.prevent="cambiarPagina(page)">
                                                                             </a>
                                                                      </li>
                                                                      <li v-if="paginacion.current_page < paginacion.last_page"
                                                                             class="page-item">
                                                                             <a class="page-link" href="#"
                                                                                    @click.prevent="cambiarPagina(paginacion.current_page + 1)">
                                                                                    <span aria-hidden="true">&raquo;</span></a>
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
       <div v-if="crearPermiso" class="modal fade" id="modalNuevaIncidencia" data-bs-backdrop="static" data-bs-keyboard="false"
              tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
              <div class="modal-dialog">
                     <div class="modal-content">
                            <div class="modal-header">
                                   <h5 class="modal-title" id="modalNuevaIncidenciaLabel">Nueva Incidencia</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                          @click="borrarDatos()"></button>
                            </div>
                            <div class="modal-body">
                                   <fieldset class="border p-2 mb-2">
                                          <legend></legend>


                                          <div class="row">

                                                 <div class="col-sm-6 col-md-6 mb-2">
                                                        <label for="floatingInputCodigo">Fecha:</label>
                                                        <input type="date" class="form-control form-control-sm"
                                                               v-model="fecha">
                                                 </div>



                                          </div>

                                          <div class="row">
                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Asunto:</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               v-model="asunto">
                                                 </div>

                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Descripción:</label>
                                                        <textarea class="form-control form-control-sm" name="nameComentario"
                                                               id="idComentario" cols="30" rows="3"
                                                               v-model="descripcion"></textarea>
                                                 </div>
                                          </div>


                                          <div class="row">

                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Foto:</label>
                                                        <input class="form-control form-control-sm" id="formFileSm" type="file"
                                                               accept=".png, .jpg" @change="handleFileUpload($event)">
                                                 </div>



                                          </div>


                                   </fieldset>




                            </div>

                            <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                          @click="borrarDatos()">Cerrar</button>
                                   <button type="button" class="btn btn-primary" @click="guardarIncidencia()">Guardar</button>
                            </div>
                     </div>
              </div>
       </div>

       <!-- Modal Editar-->
       <div v-if="editarPermiso" class="modal fade" id="modalEditarIncidencia" data-bs-backdrop="static"
              data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
              <div class="modal-dialog">
                     <div class="modal-content">
                            <div class="modal-header">
                                   <h5 class="modal-title" id="modalEditarIncidenciaLabel">Editar Incidencia</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                          @click="borrarDatos()"></button>
                            </div>
                            <div class="modal-body">
                                   <fieldset class="border p-2 mb-2">
                                          <legend></legend>


                                          <div class="row">

                                                 <div class="col-sm-6 col-md-6 mb-2">
                                                        <label for="floatingInputCodigo">Fecha:</label>
                                                        <input type="date" class="form-control form-control-sm"
                                                               v-model="fecha">
                                                 </div>



                                          </div>

                                          <div class="row">
                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Asunto:</label>
                                                        <input type="text" class="form-control form-control-sm"
                                                               v-model="asunto">
                                                 </div>

                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Descripción:</label>
                                                        <textarea class="form-control form-control-sm" name="nameComentario"
                                                               id="idComentario" cols="30" rows="3"
                                                               v-model="descripcion"></textarea>
                                                 </div>
                                          </div>


                                          <div class="row">

                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Foto:</label>
                                                        <input class="form-control form-control-sm" id="formFileSmEdit"
                                                               type="file" accept=".png, .jpg"
                                                               @change="handleFileUpload($event)">
                                                 </div>



                                          </div>


                                   </fieldset>




                            </div>

                            <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                          @click="borrarDatos()">Cerrar</button>
                                   <button type="button" class="btn btn-primary" @click="editarIncidencia()">Guardar</button>
                            </div>
                     </div>
              </div>
       </div>

       <!-- Modal Cambio de estado-->
       <div v-if="cambioEstadoPermiso" class="modal fade" id="modalEditarEstadoIncidencia" data-bs-backdrop="static"
              data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
              <div class="modal-dialog">
                     <div class="modal-content">
                            <div class="modal-header">
                                   <h5 class="modal-title" id="modalEditarEstadoIncidenciaLabel">Cambio de estado</h5>
                                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                                          @click="borrarDatos()"></button>
                            </div>
                            <div class="modal-body">
                                   <fieldset class="border p-2 mb-2">
                                          <legend></legend>


                                          <div class="row">
                                                 <label for="floatingInputCodigo">Estado:</label>
                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <div class="form-check form-check-inline">
                                                               <input class="form-check-input" type="radio"
                                                                      name="inlineRadioOptions" id="inlineRadio1"
                                                                      v-model="estado" value="ABIERTO">
                                                               <label class="form-check-label"
                                                                      for="inlineRadio1">ABIERTO</label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                               <input class="form-check-input" type="radio"
                                                                      name="inlineRadioOptions" id="inlineRadio2"
                                                                      v-model="estado" value="CERRADO">
                                                               <label class="form-check-label"
                                                                      for="inlineRadio2">CERRADO</label>
                                                        </div>

                                                 </div>
                                          </div>

                                          <div class="row">

                                                 <div class="col-sm-12 col-md-12 mb-2">
                                                        <label for="floatingInputCodigo">Nota:</label>
                                                        <textarea class="form-control form-control-sm" name="nameComentario"
                                                               id="idComentario" cols="30" rows="3"
                                                               v-model="comentario"></textarea>
                                                 </div>
                                          </div>



                                   </fieldset>




                            </div>

                            <div class="modal-footer">
                                   <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                          @click="borrarDatos()">Cerrar</button>
                                   <button type="button" class="btn btn-primary" @click="editarEstado()">Guardar</button>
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
              cambioEstadoPermiso: {
                     type: Boolean,
                     default: false,
                     required: true
              }

       },

       data() {
              return {
                     idIncidencia: "",
                     idCatAdjunto: "",
                     fecha: "",
                     asunto: "",
                     descripcion: "",
                     estado: "",
                     comentario: "",
                     email: "",

                     arrayIncidencia: [],

                     file: null,
                     fileName: '',
                     fileMimetype: '',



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
              borrarDatos() {
                     this.idIncidencia = "";
                     this.idCatAdjunto = "";
                     this.fecha = "";
                     this.asunto = "";
                     this.descripcion = "";
                     this.estado = "";
                     this.comentario = "";
                     this.email = "";

                     this.file = null;
                     this.fileName = '';
                     this.fileMimetype = '';
                     document.getElementById("formFileSm").value = "";
                     document.getElementById("formFileSmEdit").value = "";
              },
              async listaIncidencia(pagina) {
                     $('.spinner-table-per').show();
                     $(".no-resul-table-per").hide();
                     try {
                            const response = await axios.get(`/incidencias/listaIncidencia?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarNombre=${this.buscarNombre}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

                            if (response.data.success) {
                                   this.arrayIncidencia = response.data.incidencia.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
                                   this.paginacion = response.data.paginacion;
                            } else {
                                   //console.log(response.data.e)
                                   this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Incidencia] ', 3000);
                            }
                     } catch (error) {
                            // console.log(error)
                            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Incidencia]', 5000);
                     } finally {
                            $('.spinner-table-per').hide();
                            $(".no-resul-table-per").show();
                     }


              },
              cambiarPagina(pagina) {
                     this.paginacion.current_page = pagina;
                     this.listaIncidencia(pagina);
              },
              ordenarColumnaTabla(dato) {
                     let self = this;
                     if (self.ordenarColumna == "asc") {
                            self.ordenarColumna = "desc";
                            self.datoOrdenar = dato;
                            self.listaIncidencia();
                     } else if (self.ordenarColumna == "desc") {
                            self.ordenarColumna = "asc";
                            self.datoOrdenar = dato;
                            self.listaIncidencia();
                     }
              },
              handleFileUpload(event) {
                     // Accede al archivo subido
                     const file = event.target.files[0];
                     //const maxSizeInBytes = 5 * 1024 * 1024; // 5 MB

                     if (file) {
                            if (file.size > 5000000) { // 5 MB
                                   this.file = null;
                                   this.fileName = '';
                                   this.fileMimetype = '';
                                   this.showAlertSwalMixin('error', 'El archivo supera los 5 MB.', 3000);
                            } else {

                                   this.file = file;
                                   this.fileName = file.name;
                                   this.fileMimetype = file.type;


                            }
                     }


              },
              guardarIncidencia() {
                     let self = this;

                     if (!self.fecha) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Fecha.', 3000);
                     } else if (!self.asunto) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Asunto.', 3000);
                     } else if (!self.descripcion) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Descripción.', 3000);
                     } else {

                            $('.spinner-per').show(); //Load button clicked show spinner


                            const formData = new FormData();
                            formData.append('fecha', self.fecha);
                            formData.append('asunto', self.asunto);
                            formData.append('descripcion', self.descripcion);
                            formData.append('files[]', self.file);

                            axios
                                   .post("/incidencias/guardar", formData, {

                                   })
                                   .then(response => {
                                          const { success } = response.data;
                                          const { estado } = response.data;

                                          //guardando datos
                                          if (success) {
                                                 if (estado) {
                                                        self.showAlertSwalFire('success', 'Incidencia Guardado con éxito.', 5000);
                                                        $("#modalNuevaIncidencia").modal("toggle");
                                                        self.borrarDatos();
                                                        self.listaIncidencia();
                                                 } else {
                                                        self.showAlertSwalFire('error', 'No puede realizar el proceso porque tiene pagos pendientes.', 5000);
                                                 }
                                          } else {
                                                 console.log(response.data.e)
                                                 self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Incidencia]', 10000);

                                          }
                                   })
                                   .catch(error => {
                                          console.log(error)
                                          self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Incidencia]', 10000);
                                   })
                                   .finally(() => {
                                          $(".spinner-per").hide(); //Request is complete so hide spinner
                                   });



                     }
              },
              downloadFile(item) {

                     const fileUrl = `/incidencias/downloadFile?name=${item.file_filename}&route=${item.route}`;

                     // Realizar la petición GET al archivo
                     axios.get(fileUrl, { responseType: 'blob' })
                            .then(response => {
                                   // Crear una URL del archivo
                                   const url = URL.createObjectURL(new Blob([response.data]));

                                   // Crear un enlace y descargar el archivo
                                   const link = document.createElement('a');
                                   link.href = url;
                                   link.setAttribute('download', item.file_filename);
                                   link.style.display = 'none';
                                   document.body.appendChild(link);
                                   link.click();
                                   document.body.removeChild(link);
                            })
                            .catch(error => {
                                   console.error(error);
                            });
              },
              informacionEditarIncidencia(item) {
                     this.idIncidencia = item.id_incidencia;
                     this.idCatAdjunto = item.id_cat_adjunto;
                     this.fecha = item.fecha;
                     this.asunto = item.asunto;
                     this.descripcion = item.descripcion;
                     this.estado = item.estado;
                     this.comentario = item.comentario;
                     this.email = item.email;
              },
              editarIncidencia() {
                     let self = this;

                     if (!self.fecha) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Fecha.', 3000);
                     } else if (!self.asunto) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Asunto.', 3000);
                     } else if (!self.descripcion) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar Descripción.', 3000);
                     } else {

                            $('.spinner-per').show(); //Load button clicked show spinner


                            const formData = new FormData();
                            formData.append('idIncidencia', self.idIncidencia);
                            formData.append('idCatAdjunto', self.idCatAdjunto);
                            formData.append('fecha', self.fecha);
                            formData.append('asunto', self.asunto);
                            formData.append('descripcion', self.descripcion);
                            formData.append('files[]', self.file);

                            axios
                                   .post("/incidencias/editar", formData, {

                                   })
                                   .then(response => {
                                          const { success } = response.data;
                                          const { estado } = response.data;

                                          //guardando datos
                                          if (success) {
                                                 if (estado) {
                                                        self.showAlertSwalFire('success', 'Incidencia Editado con éxito.', 5000);
                                                        $("#modalEditarIncidencia").modal("toggle");
                                                        self.borrarDatos();
                                                        self.listaIncidencia();
                                                 } else {
                                                        self.showAlertSwalFire('error', 'No puede realizar el proceso porque tiene pagos pendientes.', 5000);
                                                 }
                                          } else {
                                                 console.log(response.data.e)
                                                 self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar Incidencia]', 10000);

                                          }
                                   })
                                   .catch(error => {
                                          //console.log(error)
                                          self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar Incidencia]', 10000);
                                   })
                                   .finally(() => {
                                          $(".spinner-per").hide(); //Request is complete so hide spinner
                                   });



                     }
              },
              editarEstado() {
                     let self = this;

                     if (!self.estado) {
                            self.showAlertSwalMixin('error', 'Tiene que seleccionar estado.', 3000);
                     } else if (!self.comentario) {
                            self.showAlertSwalMixin('error', 'Tiene que llenar comentario.', 3000);
                     } else {

                            $('.spinner-per').show(); //Load button clicked show spinner

                            axios
                                   .post("/incidencias/editEstadoIncidencia", {
                                          idIncidencia: self.idIncidencia,
                                          estado: self.estado,
                                          comentario: self.comentario,
                                          email: self.email,

                                          fecha: self.fecha,
                                          asunto: self.asunto,
                                          descripcion: self.descripcion

                                   })
                                   .then(response => {
                                          const { success } = response.data;

                                          //guardando datos
                                          if (success) {
                                                 self.showAlertSwalFire('success', 'Estado editado con éxito.', 5000);
                                                 $("#modalEditarEstadoIncidencia").modal("toggle");
                                                 self.borrarDatos();
                                                 self.listaIncidencia();
                                          } else {
                                                 //console.log(response.data.e)
                                                 self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Estado Editado Visitante]', 10000);

                                          }
                                   })
                                   .catch(error => {
                                          //console.log(error)
                                          self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Estado Editado Visitante]', 10000);
                                   })
                                   .finally(() => {
                                          $(".spinner-per").hide(); //Request is complete so hide spinner
                                   });



                     }
              },
       },
       mounted() {
              this.listaIncidencia();

       }

}
</script>

<style scoped></style>