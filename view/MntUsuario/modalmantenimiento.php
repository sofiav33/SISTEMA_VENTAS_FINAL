<!-- Formulario modal: Nuevo Registro / Editar Usuario -->
<div id="modalmantenimiento" class="modal fade" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content bd-0 tx-14">
            <form method="post" id="usuario_form" autocomplete="off">
                <div class="modal-header pd-y-20 pd-x-25">
                    <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold" id="mdltitulo"></h6>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pd-25">
                    <input type="hidden" id="usu_id" name="usu_id">

                    <div class="form-group">
                        <label class="form-control-label tx-semibold" for="usu_nom">Nombre <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" id="usu_nom" name="usu_nom" maxlength="150" placeholder="Ingrese Nombre" required>
                    </div>

                    <div class="form-group">
                        <label class="form-control-label tx-semibold" for="usu_sesion">Usuario (Sesión) <span class="tx-danger">*</span></label>
                        <input type="text" class="form-control" id="usu_sesion" name="usu_sesion" maxlength="150" placeholder="Ingrese Usuario" required>
                    </div>

                    <div class="form-group mg-b-0">
                        <label class="form-control-label tx-semibold" for="usu_clave" id="lbl_clave">Contraseña <span class="tx-danger">*</span></label>
                        <div class="input-clave">
                            <input type="password" class="form-control" id="usu_clave" name="usu_clave" placeholder="Ingrese Contraseña" autocomplete="new-password">
                            <button type="button" class="btn-ver-clave" data-target="#usu_clave" title="Mostrar / ocultar"><i class="fa fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium" data-dismiss="modal">Cerrar</button>
                    <button type="submit" id="btnGuardar" class="btn btn-info tx-11 tx-uppercase pd-y-12 pd-x-25 tx-mont tx-medium">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
