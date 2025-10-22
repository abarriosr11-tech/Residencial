<template>
  <div>
    <div class="card mb-2">
      <div class="card-body">



        <fieldset class="border p-2 mb-2">
          <legend></legend>


          <div class="row">
            <div class="col-6 col-sm-3 col-md-3 col-lg-2 mb-2">
              <label for="">Fecha Pago:</label>
              <input type="date" class="form-control form-control-sm" v-on:keyup.enter="listaPago()"
                v-model="buscarFechaPago">
            </div>

            <div class="col-12 col-sm-5 col-md-4 col-lg-4 mb-2">
              <label for="">Nombre:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaPago()"
                v-model="buscarNombre">
            </div>

            <div class="col-12 col-sm-5 col-md-4 col-lg-4 mb-2">
              <label for="">Recibo:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaPago()"
                v-model="buscarRecibo">

            </div>



            <div class="col-sm-1 col-md-1 mb-2 text-center">

              <button type="button" class="btn btn-primary btn-sm" @click="listaPago()" data-bs-toggle="tooltip"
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
            <select class="form-select" style=" font-size: 12px;height: 28px;" v-model="idMostrarPaginas"
              @change="listaPago()">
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
              data-bs-target="#modalNuevoPago">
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

                <th style="width: 150px;" scope="col" >#</th>
                <th scope="col" @click="ordenarColumnaTabla('usuario')">Nombre
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'usuario' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>

                <th scope="col" @click="ordenarColumnaTabla('fecha_pago')">Fecha pago
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_pago' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>

                <th scope="col" @click="ordenarColumnaTabla('fecha_inicio')">Fecha Inicio
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_inicio' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('fecha_final')">Fecha Final
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'fecha_final' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('no_recibo')">No. Recibo
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'no_recibo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('precio')">Precio
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'precio' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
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
              <tr v-for="item in this.arrayPago" :key="item.id">



                <td style="width: 150px;">

                  <button type="button" v-if="editarPermiso" class="btn btn-success btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEditarPago" @click="informacionEditarPago(item)">
                    <i class="fas fa-pen-square" aria-hidden="true"></i>
                  </button>

                  <button type="button" v-if="eliminarPermiso" class="btn btn-danger btn-sm" @click="eliminarPago(item)">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                  <button type="button" class="btn btn-primary btn-sm" @click="generarPDFPagos(item)">
                    <i class="fa-solid fa-cloud-arrow-down" aria-hidden="true"></i>
                  </button>

                </td>
                <td v-text="item.usuario"></td>
                <td v-text="item.fecha_pago"></td>
                <td v-text="item.fecha_inicio"></td>
                <td v-text="item.fecha_final"></td>
                <td v-text="item.no_recibo"></td>
                <td v-text="item.precio_formato"></td>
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

            <label>Mostrando registros del <label v-text="paginacion.from != null ? paginacion.from : 0"></label>
              al <label v-text="paginacion.to != null ? paginacion.to : 0"></label> de un total de <label
                v-text="paginacion.total"></label> registros</label>
          </div>
          <div class="col-sm-6 col-md-6 text-center">
            <div class="row" style="display: table; margin: auto;">
              <div class="col-sm-12 col-md-12 text-center">
                <nav aria-label="Page navigation example">
                  <ul class="pagination pagination-sm">
                    <li v-if="paginacion.current_page > 1" class="page-item">
                      <a class="page-link" href="#" @click.prevent="cambiarPagina(paginacion.current_page - 1)"><span
                          aria-hidden="true">&laquo;</span></a>
                    </li>
                    <li v-for="page in pagesNumber" :key="page" v-bind:class="[page == isActived ? 'active' : '']"
                      class="page-item">
                      <a v-text="page" class="page-link" href="#" @click.prevent="cambiarPagina(page)">
                      </a>
                    </li>
                    <li v-if="paginacion.current_page < paginacion.last_page" class="page-item">
                      <a class="page-link" href="#" @click.prevent="cambiarPagina(paginacion.current_page + 1)"> <span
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
  <div v-if="crearPermiso" class="modal fade" id="modalNuevoPago" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalNuevoPagoLabel">Nuevo Pago</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">
          <fieldset class="border p-2 mb-2">
            <legend></legend>

            <div class="row">
              <div class="col-12 mb-2">
                <label for="floatingInputCodigo">Usuario:</label>
                <multiselect v-model="idUsuario" :options="arrayUsuario" :custom-label="nameWithLang"
                  placeholder="Seleccionar usuario" label="nombre_completo" track-by="nombre_completo"></multiselect>
              </div>
            </div>


            <div class="row">
              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha pago:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaPago">
              </div>
            </div>

            <div class="row">



              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha Inicio:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaInicio">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha Final:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaFin">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">No. Recibo:</label>
                <input type="text" class="form-control form-control-sm" v-model="noRecibo">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Precio:</label>
                <input type="number" class="form-control form-control-sm" v-model="precio">
              </div>

            </div>


            <div class="row">
              <div class="col-sm-12 col-md-12 mb-2">
                <label for="floatingInputCodigo">Comentario:</label>
                <textarea class="form-control form-control-sm" name="nameComentario" id="idComentario" cols="30" rows="3"
                  v-model="comentario"></textarea>
              </div>
            </div>

          </fieldset>




        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="borrarDatos()">Cerrar</button>
          <button type="button" class="btn btn-primary" @click="guardarPago()">Guardar</button>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal Editar-->
  <div v-if="editarPermiso" class="modal fade" id="modalEditarPago" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarPagoLabel">Nuevo Pago</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">
          <fieldset class="border p-2 mb-2">
            <legend></legend>

            <div class="row">
              <div class="col-12 mb-2">
                <label for="floatingInputCodigo">Usuario:</label>
                <multiselect v-model="idUsuario" :options="arrayUsuario" :custom-label="nameWithLang"
                  placeholder="Seleccionar usuario" label="nombre_completo" track-by="nombre_completo"></multiselect>
              </div>
            </div>


            <div class="row">
              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha pago:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaPago">
              </div>
            </div>

            <div class="row">



              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha Inicio:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaInicio">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Fecha Final:</label>
                <input type="date" class="form-control form-control-sm" v-model="fechaFin">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">No. Recibo:</label>
                <input type="text" class="form-control form-control-sm" v-model="noRecibo">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Precio:</label>
                <input type="number" class="form-control form-control-sm" v-model="precio">
              </div>

            </div>


            <div class="row">
              <div class="col-sm-12 col-md-12 mb-2">
                <label for="floatingInputCodigo">Comentario:</label>
                <textarea class="form-control form-control-sm" name="nameComentario" id="idComentario" cols="30" rows="3"
                  v-model="comentario"></textarea>
              </div>
            </div>

          </fieldset>




        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="borrarDatos()">Cerrar</button>
          <button type="button" class="btn btn-primary" @click="editarPago()">Guardar</button>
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
    eliminarPermiso: {
      type: Boolean,
      default: false,
      required: true
    },


  },
  data() {
    return {
      idPago: "",
      idUsuario: "",
      fechaPago: "",
      fechaInicio: "",
      fechaFin: "",
      noRecibo: "",
      precio: 0,
      comentario: "",

      arrayPago: [],
      arrayUsuario: [],

      //BUSCAR
      buscarFechaPago:"",
      buscarNombre: "",
      buscarRecibo: "",

      //ORDENAR ASCENDETE O DESCENDENTE
      ordenarColumna: "desc",
      datoOrdenar: "fecha_final",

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
      this.idPago = "";
      this.idUsuario = "";
      this.fechaPago = "";
      this.fechaInicio = "";
      this.fechaFin = "";
      this.noRecibo = "";
      this.precio = 0;
      this.comentario = "";

    },
    async listaPago(pagina) {
      $('.spinner-table-per').show();
      $(".no-resul-table-per").hide();
      try {
        const response = await axios.get(`/pagos/listaPago?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarRecibo=${this.buscarRecibo}&buscarNombre=${this.buscarNombre}&buscarFechaPago=${this.buscarFechaPago}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

        if (response.data.success) {
          this.arrayPago = response.data.pago.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
          this.paginacion = response.data.paginacion;
        } else {
          console.log(response.data.e)
          this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista listaPago] ', 3000);
        }
      } catch (error) {
        // console.log(error)
        this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista listaPago]', 5000);
      } finally {
        $('.spinner-table-per').hide();
        $(".no-resul-table-per").show();
      }


    },
    cambiarPagina(pagina) {
      this.paginacion.current_page = pagina;
      this.listaPago(pagina);
    },
    ordenarColumnaTabla(dato) {
      let self = this;
      if (self.ordenarColumna == "asc") {
        self.ordenarColumna = "desc";
        self.datoOrdenar = dato;
        self.listaPago();
      } else if (self.ordenarColumna == "desc") {
        self.ordenarColumna = "asc";
        self.datoOrdenar = dato;
        self.listaPago();
      }
    },
    async listaUsuario() {

      try {
        const response = await axios.get(`/pagos/listUsuario`);
        // console.log(response)
        if (response.data.success) {
          this.arrayUsuario = response.data.usuario;
        } else {
          //   console.log(response.data.e)
          this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Usuario] ', 3000);
        }
      } catch (error) {
        // console.log(error)
        this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Usuario]', 5000);
      } /* finally {
        $('.spinner-table-per').hide();
        $(".no-resul-table-per").show();
        } */


    },
    nameWithLang({ nombre_completo }) {
      return `${nombre_completo}`
    },
    guardarPago() {
      let self = this;

      if (!self.idUsuario) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar Usuario.', 3000);
      } else if (!self.fechaPago) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha pago.', 3000);
      } else if (!self.fechaInicio) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha inicio.', 3000);
      } else if (!self.fechaFin) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha final.', 3000);
      } else if (!self.noRecibo) {
        self.showAlertSwalMixin('error', 'Tiene que llenar No. Recibo.', 3000);
      } else if (!self.precio) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Precio.', 3000);
      } else {

        $('.spinner-per').show(); //Load button clicked show spinner

        axios
          .post("/pagos/guardar", {

            idUsuario: self.idUsuario.id_usuario,
            fechaPago: self.fechaPago,
            fechaInicio: self.fechaInicio,
            fechaFin: self.fechaFin,
            noRecibo: self.noRecibo,
            precio: self.precio,
            comentario: self.comentario,

          })
          .then(response => {
            const { success } = response.data;

            //guardando datos
            if (success) {
              self.showAlertSwalFire('success', 'Pago Guardado con éxito.', 5000);
              $("#modalNuevoPago").modal("toggle");
              self.borrarDatos();
              self.listaPago();
            } else {
              //console.log(response.data.e)
              self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Pago]', 10000);

            }
          })
          .catch(error => {
            //console.log(error)
            self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Pago]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });



      }


    },
    informacionEditarPago(item) {
      this.idPago = item.id_pago;
      this.idUsuario = { id_usuario: item.id_usuario, nombre_completo: item.usuario }
      this.fechaPago = item.fecha_pago;
      this.fechaInicio = item.fecha_inicio;
      this.fechaFin = item.fecha_final;
      this.noRecibo = item.no_recibo;
      this.precio = item.precio;
      this.comentario = item.comentario;
    },
    editarPago() {
      let self = this;

      if (!self.idUsuario) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar Usuario.', 3000);
      } else if (!self.fechaPago) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha pago.', 3000);
      } else if (!self.fechaInicio) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha inicio.', 3000);
      } else if (!self.fechaFin) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Fecha final.', 3000);
      } else if (!self.noRecibo) {
        self.showAlertSwalMixin('error', 'Tiene que llenar No. Recibo.', 3000);
      } else if (!self.precio) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Precio.', 3000);
      } else {

        $('.spinner-per').show(); //Load button clicked show spinner

        axios
          .post("/pagos/editar", {
            idPago: self.idPago,
            idUsuario: self.idUsuario.id_usuario,
            fechaPago: self.fechaPago,
            fechaInicio: self.fechaInicio,
            fechaFin: self.fechaFin,
            noRecibo: self.noRecibo,
            precio: self.precio,
            comentario: self.comentario,

          })
          .then(response => {
            const { success } = response.data;

            //guardando datos
            if (success) {
              self.showAlertSwalFire('success', 'Pago Guardado con éxito.', 5000);
              $("#modalEditarPago").modal("toggle");
              self.borrarDatos();
              self.listaPago();
            } else {
              console.log(response.data.e)
              self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Pago]', 10000);

            }
          })
          .catch(error => {
            console.log(error)
            self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Pago]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });



      }


    },
    eliminarPago(item) {
      Swal.fire({
        title: '¿Está seguro que desea eliminar el Pago recibo No. ' + item.no_recibo + '?',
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
            .post("/pagos/eliminar", {
              idPago: item.id_pago
            })
            .then(response => {
              const { success } = response.data;


              //guardando datos
              if (success) {
                this.listaPago();
                Swal.fire(
                  'Pago eliminado con éxito!',
                  '',
                  'success'
                )
              } else {
                console.log(response.data.e)
                this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Eliminar Pago]', 10000);
              }
            })
            .catch(error => {
              console.log(error)
              this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Eliminar Pago]', 10000);
            })
            .finally(() => {
              $(".spinner-per").hide(); //Request is complete so hide spinner
            });



        }
      })
    },
    generarPDFPagos(item) {
      window.open("/pagos/reportepagopdf/" + item.id_pago);
    },
  }
  ,
  mounted() {
    this.listaPago();
    this.listaUsuario();
  }
}
</script>

<style ></style>