<template>
  <div>
    <div class="card mb-2">
      <div class="card-body">



        <fieldset class="border p-2 mb-2">
          <legend></legend>


          <div class="row">

            <div class="col-12 col-sm-5 col-md-3 col-lg-3 mb-2">
              <label for="">Nombre:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaUsuario()"
                v-model="buscarNombre">
            </div>



            <div class="col-12 col-sm-5 col-md-3 col-lg-3 mb-2">
              <label for="">Apellido:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaUsuario()"
                v-model="buscarApellido">

            </div>

            <div class="col-12 col-sm-5 col-md-2 col-lg-2 mb-2">
              <label for="">Email:</label>
              <input type="text" class="form-control form-control-sm" v-on:keyup.enter="listaUsuario()"
                v-model="buscarEmail">

            </div>


            <div class="col-sm-1 col-md-1 mb-2 text-center">

              <button type="button" class="btn btn-primary btn-sm" @click="listaUsuario()" data-bs-toggle="tooltip"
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
              @change="listaUsuario()">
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
              data-bs-target="#modalNuevoUsuario">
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

                <th style="width: 150px;" scope="col" v-if="editarPermiso || cambioPassPermiso">#</th>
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
                <th scope="col" @click="ordenarColumnaTabla('tipo_usuario')">Tipo usuario
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'tipo_usuario' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('rol')">Rol
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'rol' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>
                <th scope="col" @click="ordenarColumnaTabla('estado')">Estado
                  <i style="float: right;"
                    v-bind:class="[ordenarColumna == 'asc' && datoOrdenar == 'estado' ? 'fas fa-sort-up' : 'fas fa-sort-down',]"
                    aria-hidden="true"></i>
                </th>


              </tr>
            </thead>
            <tbody class="text-center">
              <tr v-for="item in this.arrayUsuario" :key="item.id">



                <td style="width: 150px;" v-if="editarPermiso || cambioPassPermiso">


                  <button v-if="editarPermiso" type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEditarUsuario" @click="informacionEditarUsuario(item)">
                    <i class="fas fa-pen-square" aria-hidden="true"></i>
                  </button>

                  <button v-if="cambioPassPermiso" type="button" class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                    data-bs-target="#modalEditarPass" @click="verInformacionEditarPass(item)">
                    <i class="fas fa-lock" aria-hidden="true"></i>
                  </button>

                </td>
                <td v-text="item.username"></td>
                <td v-text="item.nombre_completo"></td>
                <td v-text="item.email"></td>
                <td v-text="item.tipo_usuario"></td>
                <td v-text="item.rol"></td>
                <td v-text="item.estado"></td>

              </tr>

            </tbody>

            <tfoot v-if="this.paginacion.total == 0" class="text-center">
              <tr>
                <td style="font-weight: bold" colspan="8">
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
  <div v-if="crearPermiso" class="modal fade" id="modalNuevoUsuario" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalNuevoUsuarioLabel">Nuevo usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">
          <fieldset class="border p-2 mb-2">
            <legend></legend>

            <div class="row">

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="">Rol:</label>

                <select v-model="idRol" class="form-select form-select-sm">
                  <option v-for="item in arrayRol" :key="item.id_rol" :label="item.rol" :value="item.id_rol">{{ item.rol
                  }}</option>
                </select>

              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Username:</label>
                <input type="text" class="form-control form-control-sm" v-model="username">
              </div>

            </div>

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
                <label for="floatingInputCodigo">Email:</label>
                <input type="email" class="form-control form-control-sm" v-on:blur="encontrarCorreo()" v-model="email">
              </div>

            </div>

            <div class="row">
              <label for="floatingInputCodigo">Recibir correo de incidencia:</label>
              <div class="col-sm-12 col-md-12 mb-2">

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="recibirEmailIncidencia"
                    id="inlineRadio1recibirEmailIncidencia" v-model="recibirEmailIncidencia" value="SI">
                  <label class="form-check-label" for="inlineRadio1recibirEmailIncidencia">SI</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="recibirEmailIncidencia"
                    id="inlineRadio2recibirEmailIncidencia" v-model="recibirEmailIncidencia" value="NO">
                  <label class="form-check-label" for="inlineRadio2recibirEmailIncidencia">NO</label>
                </div>

              </div>


            </div>



            <div class="row">
              <label for="floatingInputCodigo">Tipo usuario:</label>
              <div class="col-sm-12 col-md-12 mb-2">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstipoUsuario" id="inlineRadio1"
                    v-model="tipoUsuario" value="USUARIO">
                  <label class="form-check-label" for="inlineRadio1">Usuario</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstipoUsuario" id="inlineRadio2"
                    v-model="tipoUsuario" value="RESIDENTE">
                  <label class="form-check-label" for="inlineRadio2">Residente</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstipoUsuario" id="inlineRadio3"
                    v-model="tipoUsuario" value="EXTERNO">
                  <label class="form-check-label" for="inlineRadio3">Externo</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstipoUsuario" id="inlineRadio4"
                    v-model="tipoUsuario" value="GARITA">
                  <label class="form-check-label" for="inlineRadio4">Garita</label>
                </div>
              </div>
            </div>

          </fieldset>




          <fieldset class="border p-2 mb-2">
            <legend></legend>
            <div class="row">
              <div class="col-12 col-sm-6 col-md-6 mb-2">

                <label>Contraseña:</label>
                <input type="password" class="form-control form-control-sm" v-model="pass" />

              </div>

              <div class="col-12 col-sm-6 col-md-6 mb-2">

                <label>Confirmar contraseña:</label>
                <input type="password" v-on:blur="coincidePassword()" class="form-control form-control-sm"
                  v-model="passConfirmar" />

              </div>
            </div>
          </fieldset>

          <fieldset class="border p-2 mb-2" v-if="tipoUsuario == 'RESIDENTE'">
            <legend></legend>
            <label for="" style="font-weight: bold;"> Información Residente</label>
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
          <button type="button" class="btn btn-primary" @click="guardarUsuario()">Guardar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Editar-->
  <div v-if="editarPermiso" class="modal fade" id="modalEditarUsuario" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarUsuarioLabel">Editar usuario</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">
          <fieldset class="border p-2 mb-2">
            <legend></legend>

            <div class="row">

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="">Rol:</label>

                <select v-model="idRol" class="form-select form-select-sm">
                  <option v-for="item in arrayRol" :key="item.id_rol" :label="item.rol" :value="item.id_rol">{{ item.rol
                  }}</option>
                </select>

              </div>

              <div class="col-sm-6 col-md-6 mb-2">
                <label for="floatingInputCodigo">Username:</label>
                <input type="text" class="form-control form-control-sm" v-model="username">
              </div>



            </div>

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
                <label for="floatingInputCodigo">Email:</label>
                <input type="email" class="form-control form-control-sm" v-on:blur="encontrarCorreoEditar()"
                  v-model="email">
              </div>




            </div>

            <div class="row">
              <label for="floatingInputCodigo">Recibir correo de incidencia:</label>
              <div class="col-sm-12 col-md-12 mb-2">

                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsrecibirEmailIncidencia"
                    id="inlineRadio1recibirEmailIncidencia" v-model="recibirEmailIncidencia" value="SI">
                  <label class="form-check-label" for="inlineRadio1recibirEmailIncidencia">SI</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsrecibirEmailIncidencia"
                    id="inlineRadio2recibirEmailIncidencia" v-model="recibirEmailIncidencia" value="NO">
                  <label class="form-check-label" for="inlineRadio2recibirEmailIncidencia">NO</label>
                </div>

              </div>


            </div>

            <div class="row">
              <label for="floatingInputCodigo">Tipo usuario:</label>
              <div class="col-sm-12 col-md-12 mb-2">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio1"
                    v-model="tipoUsuario" value="USUARIO">
                  <label class="form-check-label" for="inlineRadio1">Usuario</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio2"
                    v-model="tipoUsuario" value="RESIDENTE">
                  <label class="form-check-label" for="inlineRadio2">Residente</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptions" id="inlineRadio3"
                    v-model="tipoUsuario" value="EXTERNO">
                  <label class="form-check-label" for="inlineRadio3">Externo</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionstipoUsuario" id="inlineRadio4"
                    v-model="tipoUsuario" value="GARITA">
                  <label class="form-check-label" for="inlineRadio4">Garita</label>
                </div>
              </div>
            </div>


            <div class="row">
              <div class="col-sm-7 col-md-7 mb-2">
                <label for="">Estatus:</label>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsEstatus" id="inlineRadio1Estatus"
                    v-model="estado" value="ACTIVO">
                  <label class="form-check-label" for="inlineRadio1">Activo</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="inlineRadioOptionsEstatus" id="inlineRadio2Estatus"
                    v-model="estado" value="INACTIVO">
                  <label class="form-check-label" for="inlineRadio2">Inactivo</label>
                </div>
              </div>

            </div>


          </fieldset>







        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="borrarDatos()">Cerrar</button>
          <button type="button" class="btn btn-primary" @click="editarUsuario()">Guardar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div v-if="cambioPassPermiso" class="modal fade" id="modalEditarPass" data-bs-backdrop="static" data-bs-keyboard="false"
    tabindex="-1" aria-labelledby="modalNuevoProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditarPassLabel">Editar contraseña</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
            @click="borrarDatos()"></button>
        </div>
        <div class="modal-body">

          <fieldset class="border p-2 mb-2">
            <legend></legend>
            <div class="row">
              <div class="col-12 col-sm-6 col-md-6 mb-2">

                <label>Contraseña:</label>
                <input type="password" class="form-control form-control-sm" v-model="pass" />

              </div>

              <div class="col-12 col-sm-6 col-md-6 mb-2">

                <label>Confirmar contraseña:</label>
                <input type="password" v-on:blur="coincidePassword()" class="form-control form-control-sm"
                  v-model="passConfirmar" />

              </div>
            </div>
          </fieldset>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="borrarDatos()">Cerrar</button>
          <button type="button" class="btn btn-primary" @click="editPass()">Guardar</button>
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
    cambioPassPermiso: {
      type: Boolean,
      default: false,
      required: true
    }

  },
  data() {
    return {
      idUsuario: "",
      idSucursal: "",
      estado: "",
      tipoUsuario: "USUARIO",
      username: "",
      nombre: "",
      apellido: "",
      cui: "",
      email: "",
      emailAuxiliar: "",
      pass: "",
      passConfirmar: "",
      passCoincide: false,
      idRol: "",
      recibirEmailIncidencia: "NO",

      arrayUsuario: [],
      arraySucursal: [],
      arrayRol: [],
      correoEncontrado: "",


      // Residente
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


      //BUSCAR
      buscarNombre: "",
      buscarApellido: "",
      buscarEmail: "",

      //ORDENAR ASCENDETE O DESCENDENTE
      ordenarColumna: "asc",
      datoOrdenar: "id_usuario",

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
    async listaUsuario(pagina) {
      $('.spinner-table-per').show();
      $(".no-resul-table-per").hide();
      try {
        const response = await axios.get(`/usuarios/listaUsuario?page=${pagina}&numPagina=${this.idMostrarPaginas}&buscarApellido=${this.buscarApellido}&buscarNombre=${this.buscarNombre}&buscarEmail=${this.buscarEmail}&ordenar=${this.ordenarColumna}&datoOrdenar=${this.datoOrdenar}`);

        if (response.data.success) {
          this.arrayUsuario = response.data.usuario.data; //DATO DEL ARRAY DONDE SE VA A MOSTRAR EN LA TABLA
          this.paginacion = response.data.paginacion;
        } else {
          //   console.log(response.data.e)
          this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Usuario] ', 3000);
        }
      } catch (error) {
        // console.log(error)
        this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Usuario]', 5000);
      } finally {
        $('.spinner-table-per').hide();
        $(".no-resul-table-per").show();
      }


    },
    borrarDatos() {
      this.idUsuario = "";
      this.idSucursal = "";
      this.estado = "";
      this.tipoUsuario = "USUARIO";
      this.username = "";
      this.nombre = "";
      this.apellido = "";
      this.cui = "";
      this.email = "";
      this.emailAuxiliar = "";
      this.pass = "";
      this.passConfirmar = "";
      this.passCoincide = false;
      this.idRol = "";
      this.correoEncontrado = "";
      this.recibirEmailIncidencia = "NO";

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
      this.listaUsuario(pagina);
    },
    ordenarColumnaTabla(dato) {
      let self = this;
      if (self.ordenarColumna == "asc") {
        self.ordenarColumna = "desc";
        self.datoOrdenar = dato;
        self.listaUsuario();
      } else if (self.ordenarColumna == "desc") {
        self.ordenarColumna = "asc";
        self.datoOrdenar = dato;
        self.listaUsuario();
      }
    },
    coincidePassword() {
      let self = this;
      //mensaje
      const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', Swal.stopTimer)
          toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
      })

      if (self.pass != self.passConfirmar) {
        Toast.fire({
          icon: "error",
          title: "Contraseñas no coinciden."
        });
        self.passCoincide = true;
      } else {
        self.passCoincide = false;
      }
    },
    async listaRol() {

      try {
        const response = await axios.get(`/usuarios/listaRoles`);

        if (response.data.success) {
          this.arrayRol = response.data.rol;
        } else {
          //   console.log(response.data.e)
          this.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Lista Rol] ', 3000);
        }
      } catch (error) {
        // console.log(error)
        this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Lista Rol]', 5000);
      } /* finally {
        $('.spinner-table-per').hide();
        $(".no-resul-table-per").show();
      } */


    },
    validEmail: function (email) {
      let re = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
      return re.test(email);
    },
    encontrarCorreo() {
      let self = this;

      if (!self.email) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Correo.', 3000);
      } else {

        axios
          .post("/usuarios/encontrarCorreoUsuario", {
            //mandamos los datos al controlador para guardarlo
            email: self.email
          })
          .then(response => {
            //guardando datos


            if (response.data.success) {
              if (response.data.encontrarCorreo.length > 0) {
                self.correoEncontrado = true;
                self.showAlertSwalFire('error', 'Correo ya esta registrado.', 5000);
              } else {
                self.correoEncontrado = false;
              }
            } else {
              // console.log(response.data.e)
              self.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Encontrar correo] ', 3000);
            }


          })
          .catch(error => {
            //console.log(error)
            self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Encontrar correo', 10000);
          })
        /*  .finally(() => {
             $(".spinner-per").hide(); //Request is complete so hide spinner
         }); */

      }
    },
    guardarUsuario() {
      let self = this;

      if (!self.username) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Username.', 3000);
      } else if (!self.nombre) {
        self.showAlertSwalMixin('error', 'Tiene que llenar nombre.', 3000);
      } else if (!self.apellido) {
        self.showAlertSwalMixin('error', 'Tiene que llenar apellido.', 3000);
      } else if (!self.email) {
        self.showAlertSwalMixin('error', 'Tiene que llenar email.', 3000);
      } else if (!self.validEmail(self.email)) {
        self.showAlertSwalMixin('error', 'El correo electrónico debe ser válido.', 3000);
      } else if (self.correoEncontrado) {
        self.showAlertSwalMixin('error', 'Correo ya esta registrado.', 3000);
      } else if (!self.idRol) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar rol.', 3000);
      } else if (self.passCoincide) {
        self.showAlertSwalMixin('error', 'Las contraseñas no Coinciden.', 3000);
      } else if (!self.pass) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Contraseña.', 3000);
      } else if (!self.passConfirmar) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Confirmar Contraseña.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.nombreResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Nombre residente.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.apellidoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Apellido residente.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.telefonoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Teléfono residente.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.noIdentificacionResidente) {
        self.showAlertSwalMixin('error', 'Tiene que llenar No. Identificación residente.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.direccion) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Dirección.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.tieneVehiculoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar tiene vehículo.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.tieneMotocicletaResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar tiene motocicleta.', 3000);
      } else if (self.tipoUsuario == 'RESIDENTE' && !self.estadoResidente) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar estado.', 3000);
      } else {

        $('.spinner-per').show(); //Load button clicked show spinner

        axios
          .post("/usuarios/guardar", {

            username: self.username,
            nombre: self.nombre,
            apellido: self.apellido,
            cui: self.cui,
            email: self.email,
            pass: self.pass,
            tipoUsuario: self.tipoUsuario,
            recibirEmailIncidencia: self.recibirEmailIncidencia,

            //ROL
            idRol: self.idRol,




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
              self.showAlertSwalFire('success', 'Usuario Guardado con éxito.', 5000);
              $("#modalNuevoUsuario").modal("toggle");
              self.borrarDatos();
              self.listaUsuario();
            } else {
              //console.log(response.data.e)
              self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Guardar Usuario]', 10000);

            }
          })
          .catch(error => {
            //console.log(error)
            self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Guardar Usuario]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });



      }
    },
    informacionEditarUsuario(item) {
      this.idUsuario = item.id_usuario;
      this.estado = item.estado;
      this.username = item.username;
      this.nombre = item.nombre;
      this.apellido = item.apellido;
      this.tipoUsuario = item.tipo_usuario;
      this.email = item.email;
      this.emailAuxiliar = item.email;
      this.idRol = item.id_rol;
      this.recibirEmailIncidencia = item.recibir_email_incidencia;
    },
    encontrarCorreoEditar() {
      let self = this;

      if (!self.email) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Correo.', 3000);
      } else {

        if (self.email != self.emailAuxiliar) {

          axios
            .post("/usuarios/encontrarCorreoUsuario", {
              //mandamos los datos al controlador para guardarlo
              email: self.email
            })
            .then(response => {
              //guardando datos

              if (response.data.success) {
                if (response.data.encontrarCorreo.length > 0) {
                  self.correoEncontrado = true;
                  self.showAlertSwalFire('error', 'Correo ya esta registrado.', 5000);
                } else {
                  self.correoEncontrado = false;
                }
              } else {
                // console.log(response.data.e)
                self.showAlertSwalFire('error', 'Error en el proceso de la solicitud. [Encontrar correo] ', 3000);
              }

            })
            .catch(error => {
              //console.log(error)
              self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Encontrar correo', 10000);
            })
          /*  .finally(() => {
               $(".spinner-per").hide(); //Request is complete so hide spinner
           }); */

        }
      }
    },
    editarUsuario() {
      let self = this;
      if (!self.username) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Username.', 3000);
      } else if (!self.nombre) {
        self.showAlertSwalMixin('error', 'Tiene que llenar nombre.', 3000);
      } else if (!self.apellido) {
        self.showAlertSwalMixin('error', 'Tiene que llenar apellido.', 3000);
      } else if (!self.email) {
        self.showAlertSwalMixin('error', 'Tiene que llenar email.', 3000);
      } else if (!self.validEmail(self.email)) {
        self.showAlertSwalMixin('error', 'El correo electrónico debe ser válido.', 3000);
      } else if (self.correoEncontrado) {
        self.showAlertSwalMixin('error', 'Correo ya esta registrado.', 3000);
      } else if (!self.idRol) {
        self.showAlertSwalMixin('error', 'Tiene que seleccionar rol.', 3000);
      } else {

        $('.spinner-per').show(); //Load button clicked show spinner
        axios
          .post("/usuarios/editar", {
            idUsuario: self.idUsuario,
            username: self.username,
            nombre: self.nombre,
            apellido: self.apellido,
            cui: self.cui,
            email: self.email,
            tipoUsuario: self.tipoUsuario,
            estado: self.estado,
            recibirEmailIncidencia: self.recibirEmailIncidencia,

            //ROL
            idRol: self.idRol

          })
          .then(response => {
            const { success } = response.data;

            //guardando datos
            if (success) {
              self.showAlertSwalFire('success', 'Usuario editado con éxito.', 5000);
              $("#modalEditarUsuario").modal("toggle");
              self.borrarDatos();
              self.listaUsuario();
            } else {
              // console.log(response.data.e)
              self.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Editar usuario]', 10000);

            }
          })
          .catch(error => {
            //console.log(error)
            self.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Editar usuario]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });


      }
    },
    verInformacionEditarPass(item) {
      this.idUsuario = item.id_usuario;
    },
    editPass() {
      let self = this;

      if (self.passCoincide) {
        self.showAlertSwalMixin('error', 'Las contraseñas no Coinciden.', 3000);
      } else if (!self.pass) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Contraseña.', 3000);
      } else if (!self.passConfirmar) {
        self.showAlertSwalMixin('error', 'Tiene que llenar Confirmar Contraseña.', 3000);
      } else {


        $('.spinner-per').show(); //Load button clicked show spinner
        axios
          .post("/usuarios/editPass", {
            idUsuario: self.idUsuario,
            pass: self.pass

          })
          .then(response => {
            const { success } = response.data;

            //guardando datos
            if (success) {
              this.showAlertSwalFire('success', 'Contraseña editado con éxito.', 5000);
              $("#modalEditarPass").modal("toggle");
              this.borrarDatos();
              this.listaUsuario();
            } else {
              // console.log(response.data.e)
              this.showAlertSwalFire('error', 'Error en el proceso, comuníquese con el área de soporte. [Actualizar contraseña]', 10000);

            }
          })
          .catch(error => {
            //console.log(error)
            this.showAlertSwalFire('error', 'Hubo un error al procesar la solicitud. Intente nuevamente o contacte con soporte técnico si es necesario. [Actualizar contraseña]', 10000);
          })
          .finally(() => {
            $(".spinner-per").hide(); //Request is complete so hide spinner
          });

      }
    },

  },
  mounted() {
    this.listaUsuario();
    this.listaRol();
  }
}
</script>
  
<style scoped>
.form-control {
  text-transform: uppercase;
}
</style>