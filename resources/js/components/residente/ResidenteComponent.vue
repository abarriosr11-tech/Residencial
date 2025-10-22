<template>
  <div>
    <div class="card mb-2">
      <div class="card-body">



        <fieldset class="border p-2 mb-2">
          <legend></legend>


          <div class="row">

            <div class="col-12 col-sm-5 col-md-3 col-lg-3 mb-2">
              <label for="">Nombre:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaResidente()"
                v-model="buscarNombre">
            </div>

            <div class="col-12 col-sm-5 col-md-3 col-lg-3 mb-2">
              <label for="">Apellido:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaResidente()"
                v-model="buscarApellido">

            </div>

            <div class="col-12 col-sm-5 col-md-2 col-lg-2 mb-2">
              <label for="">Email:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaResidente()"
                v-model="buscarEmail">

            </div>


            <div class="col-sm-1 col-md-1 mb-2 text-center">

              <button type="button" class="btn btn-primary btn-sm" @click="listaResidente()" data-bs-toggle="tooltip"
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
              @change="listaResidente()">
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

                <th style="width: 150px;" scope="col" v-if="editarPermiso">#</th>
                <th scope="col" @click="ordenarColumnaTabla('username')">Username
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'username' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>

                <th scope="col" @click="ordenarColumnaTabla('nombre_completo')">Nombre
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'nombre_completo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('email')">Email
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'email' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('telefono')">Teléfono
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'telefono' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('no_identificacion')">No. Identificación
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'no_identificacion' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('estado')">Estado
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'estado' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>

                <th scope="col" @click="ordenarColumnaTabla('tiene_vehiculo')">Tiene vehículo
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'tiene_vehiculo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('cantidad_vehiculo')">Cantidad vehículo
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'cantidad_vehiculo' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>

                <th scope="col" @click="ordenarColumnaTabla('tiene_motocicleta')">Tiene motocicleta
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'tiene_motocicleta' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('cantidad_motocicleta')">Cantidad motocicleta
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'cantidad_motocicleta' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('direccion')">Dirección
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'direccion' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
              </tr>
            </thead>
            <tbody class="text-center">
              <tr v-for="item in this.arrayResidente" :key="item.id">



                <td style="width: 150px;" v-if="editarPermiso">

                  <button v-if="editarPermiso" type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEditarResidente" @click="informacionEditarResidente(item)">
                    <i class="fas fa-pen-square" aria-hidden="true"></i>
                  </button>

                </td>
                <td v-text="item.username"></td>
                <td v-text="item.nombre_completo"></td>
                <td v-text="item.email"></td>
                <td v-text="item.telefono"></td>
                <td v-text="item.no_identificacion"></td>
                <td v-text="item.estado"></td>

                <td v-text="item.tiene_vehiculo"></td>
                <td v-text="item.cantidad_vehiculo"></td>
                <td v-text="item.tiene_motocicleta"></td>
                <td v-text="item.cantidad_motocicleta"></td>
                <td v-text="item.direccion"></td>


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

  <!-- Modal Editar-->
  <div v-if="editarPermiso" class="modal fade" id="modalEditarResidente" data-bs-backdrop="static"
    data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarResidenteLabel">Editar usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">
          <fieldset class="border p-2 mb-2">
            <legend></legend>
            <div class="row">

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Nombre:</label>
                <input type="text" class="form-control form-control-sm" v-model="nombreResidente">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Apellido:</label>
                <input type="text" class="form-control form-control-sm" v-model="apellidoResidente">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Teléfono:</label>
                <input type="number" class="form-control form-control-sm" v-model="telefonoResidente">
              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">No. identificación:</label>
                <input type="text" class="form-control form-control-sm" v-model="noIdentificacionResidente">
              </div>

              <div class="col-12 mb-2">
                <label for="floatingInputCodigo">Dirección:</label>
                <input type="text" class="form-control form-control-sm" v-model="direccion">
              </div>

            </div>

            <div class="row">
              <label for="floatingInputCodigo">Estado:</label>
              <div class="col-sm-12 col-md-12 mb-2">

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsestadoResidente"
                    id="inlineRadio1estadoResidente" v-model="estadoResidente" value="SOLVENTE">
                  <label class="form-check-label" for="inlineRadio1estadoResidente">SOLVENTE</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsestadoResidente"
                    id="inlineRadio2estadoResidente" v-model="estadoResidente" value="INSOLVENTE">
                  <label class="form-check-label" for="inlineRadio2estadoResidente">INSOLVENTE</label>
                </div>

              </div>


            </div>

            <div class="row">
              <label for="floatingInputCodigo">Tiene vehículo:</label>
              <div class="col-sm-6 col-md-6 mb-2">

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstieneVehiculoResidente"
                    id="inlineRadio1tieneVehiculoResidente" v-model="tieneVehiculoResidente" value="NO">
                  <label class="form-check-label" for="inlineRadio1tieneVehiculoResidente">NO</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstieneVehiculoResidente"
                    id="inlineRadio2tieneVehiculoResidente" v-model="tieneVehiculoResidente" value="SI">
                  <label class="form-check-label" for="inlineRadio2tieneVehiculoResidente">SI</label>
                </div>

              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Cantidad vehículo:</label>
                <input type="number" class="form-control form-control-sm"
                  :disabled="tieneVehiculoResidente == 'NO' ? true : false" v-model="cantidadVehiculoResidente">
              </div>

            </div>

            <div class="row">
              <label for="floatingInputCodigo">Tiene motocicleta:</label>
              <div class="col-sm-6 col-md-6 mb-2">

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstieneMotocicletaResidente"
                    id="inlineRadio1tieneMotocicletaResidente" v-model="tieneMotocicletaResidente" value="NO">
                  <label class="form-check-label" for="tieneMotocicletaResidente">NO</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstieneMotocicletaResidente"
                    id="inlineRadio2tieneMotocicletaResidente" v-model="tieneMotocicletaResidente" value="SI">
                  <label class="form-check-label" for="inlineRadio2tieneMotocicletaResidente">SI</label>
                </div>

              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Cantidad motocicleta:</label>
                <input type="number" class="form-control form-control-sm"
                  :disabled="tieneMotocicletaResidente == 'NO' ? true : false" v-model="cantidadMotocicletaResidente">
              </div>

            </div>


          </fieldset>







        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="borrarDatos()">Cerrar</button>
          <button type="button" class="btn btn-primary" @click="editarResidente()">Guardar</button>
        </div>
      </div>
    </div>
  </div>
</template>
  
<script>
export default {
  props: {

    editarPermiso: {
      type: Boolean,
      default: false,
      required: true
    },


  },
  data() {
    return {

      // Residente
      idResidente: "",
      nombreResidente: "",
      apellidoResidente: "",
      telefonoResidente: "",
      noIdentificacionResidente: "",
      direccion: "",
      tieneVehiculoResidente: "NO",
      cantidadVehiculoResidente: 0,
      tieneMotocicletaResidente: "NO",
      cantidadMotocicletaResidente: 0,
      estadoResidente: "",

      arrayResidente: [],

      //BUSCAR
      buscarNombre: "",
      buscarApellido: "",
      buscarEmail: "",

      //ORDENAR ASCENDETE O DESCENDENTE
      ordenarColumna: "asc",
      datoOrdenar: "id_residente",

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
    async listaResidente(pagina) {
      $('.spinner-table-per').show();
      $(".no-resul-table-per").hide();
      try {
        const response = await axios.get(`/residentes/listaResidente?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarApellido=${this.buscarApellido}&buscarNombre=${this.buscarNombre}&buscarEmail=${this.buscarEmail}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

        if (response.data.success) {
          this.arrayResidente = response.data.residente.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
          this.paginacion = response.data.paginacion;
        } else {
          //   console.log(response.data.e)
          this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Residente] ', 3000);
        }
      } catch (error) {
        // console.log(error)
        this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Residente]', 5000);
      } finally {
        $('.spinner-table-per').hide();
        $(".no-resul-table-per").show();
      }


    },
    borrarDatos() {
      this.idResidente = "";
      this.nombreResidente = "";
      this.apellidoResidente = "";
      this.telefonoResidente = "";
      this.noIdentificacionResidente = "";
      this.direccion = "";
      this.tieneVehiculoResidente = "NO";
      this.cantidadVehiculoResidente = 0;
      this.tieneMotocicletaResidente = "NO";
      this.cantidadMotocicletaResidente = 0;
      this.estadoResidente = "";
    },
    cambiarPagina(pagina) {
      this.paginacion.current_page = pagina;
      this.listaResidente(pagina);
    },
    ordenarColumnaTabla(dato) {
      let self = this;
      if (self.ordenarColumna == "asc") {
        self.ordenarColumna = "desc";
        self.datoOrdenar = dato;
        self.listaResidente();
      } else if (self.ordenarColumna == "desc") {
        self.ordenarColumna = "asc";
        self.datoOrdenar = dato;
        self.listaResidente();
      }
    },
    informacionEditarResidente(item) {
      this.idResidente = item.id_residente;
      this.nombreResidente = item.nombre;
      this.apellidoResidente = item.apellido;
      this.telefonoResidente = item.telefono;
      this.noIdentificacionResidente = item.no_identificacion;
      this.direccion = item.direccion;
      this.tieneVehiculoResidente = item.tiene_vehiculo;
      this.cantidadVehiculoResidente = item.cantidad_vehiculo;
      this.tieneMotocicletaResidente = item.tiene_motocicleta;
      this.cantidadMotocicletaResidente = item.cantidad_motocicleta;
      this.estadoResidente = item.estado;
    },
    editarResidente() {
      let self = this;
      if (!self.nombreResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Nombre residente.', 3000);
      } else if (!self.apellidoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Apellido residente.', 3000);
      } else if (!self.telefonoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Teléfono residente.', 3000);
      } else if (!self.noIdentificacionResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar No. Identificación residente.', 3000);
      } else if (!self.direccion) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Dirección.', 3000);
      } else if (!self.tieneVehiculoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar tiene vehículo.', 3000);
      } else if (!self.tieneMotocicletaResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar tiene motocicleta.', 3000);
      } else if (!self.estadoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar estado.', 3000);
      } else {

        $('.spinner-per').show(); //Load button clicked show spinner

        axios
          .post("/residentes/editarResidente", {
            idResidente: self.idResidente,
            nombreResidente: self.nombreResidente,
            apellidoResidente: self.apellidoResidente,
            telefonoResidente: self.telefonoResidente,
            noIdentificacionResidente: self.noIdentificacionResidente,
            direccion: self.direccion,
            tieneVehiculoResidente: self.tieneVehiculoResidente,
            cantidadVehiculoResidente: self.tieneVehiculoResidente == 'NO' ? 0 : self.cantidadVehiculoResidente,
            tieneMotocicletaResidente: self.tieneMotocicletaResidente,
            cantidadMotocicletaResidente: self.tieneMotocicletaResidente == 'NO' ? 0 : self.cantidadMotocicletaResidente,
            estadoResidente: self.estadoResidente,
          })
          .then(response => {
            const { success } = response.data;

            //guardando datos
            if (success) {
              this.showAlertSwalFire('success', 'Residente editado con éxito.', 5000);
              $("#modalEditarResidente").modal("toggle");
              this.borrarDatos();
              this.listaResidente();
            } else {
              //console.log(response.data.e)
              this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar Residente]', 10000);

            }
          })
          .catch(error => {
            //console.log(error)
            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar Residente]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });



      }
    },
  },
  mounted() {
    this.listaResidente();

  }
}
</script>
  
<style scoped>
.form-control {
  text-transform: uppercase;
}
</style>