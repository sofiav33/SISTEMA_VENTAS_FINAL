var tabla;
var timerBusqueda;

function init() {

    $("#usuario_form").on("submit", function (e) {
        guardaryeditar(e);
    });
}

$(document).ready(function () {

    tabla = $("#usuario_data").DataTable({

        processing: true,
        serverSide: false,

        // Sin el buscador propio de DataTables: la búsqueda
        // se hace en la base de datos con el campo "Buscar"
        dom: "rtip",

        ajax: {
            url: "../../controller/usuario.php?op=listar",
            type: "GET",
            dataType: "json",
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        },

        destroy: true,
        responsive: false,
        info: true,
        pageLength: 10,
        ordering: false,

        language: {
            processing: "Procesando...",
            lengthMenu: "Mostrar _MENU_ registros",
            zeroRecords: "No se encontraron resultados",
            emptyTable: "No hay usuarios registrados",
            info: "Mostrando un total de _TOTAL_ registros",
            infoEmpty: "Mostrando un total de 0 registros",
            infoFiltered: "(filtrado de _MAX_ registros)",
            loadingRecords: "Cargando...",
            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            }
        }
    });
});


// BÚSQUEDA MIENTRAS SE ESCRIBE (por nombre o nombre de sesión, solo activos)
$(document).on("input keyup search", "#buscar_usuario", function () {

    var texto = $(this).val();

    clearTimeout(timerBusqueda);

    timerBusqueda = setTimeout(function () {
        tabla.ajax.url("../../controller/usuario.php?op=listar&buscar=" + encodeURIComponent(texto)).load();
    }, 250);
});


// RECARGAR EL LISTADO RESPETANDO LA BÚSQUEDA ACTUAL
function recargar() {
    tabla.ajax.url("../../controller/usuario.php?op=listar&buscar=" + encodeURIComponent($("#buscar_usuario").val())).load(null, false);
}


// REGISTRAR / EDITAR
function guardaryeditar(e) {

    e.preventDefault();

    var esNuevo = $("#usu_id").val() === "";

    // Validación de campos obligatorios en el navegador
    if ($.trim($("#usu_nom").val()) === "" || $.trim($("#usu_sesion").val()) === "") {
        Swal.fire("Atención", "Complete los campos obligatorios: nombre y nombre de sesión.", "warning");
        return;
    }
    if (esNuevo && $("#usu_clave").val() === "") {
        Swal.fire("Atención", "Ingrese la contraseña.", "warning");
        return;
    }

    var formData = new FormData($("#usuario_form")[0]);

    $.ajax({

        url: "../../controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function (resp) {

            if (resp.status === "success") {

                $("#usuario_form")[0].reset();
                $("#modalmantenimiento").modal("hide");

                recargar();

                Swal.fire("Correcto", resp.message, "success");

            } else {
                Swal.fire("Atención", resp.message, "warning");
            }
        },

        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire("Error", "No se pudo guardar el usuario.", "error");
        }
    });
}


// CARGAR DATOS EN EL FORMULARIO DE EDICIÓN
function editar(usu_id) {

    $.post("../../controller/usuario.php?op=mostrar", { usu_id: usu_id }, function (resp) {

        if (resp.status !== "success") {
            Swal.fire("Atención", resp.message, "warning");
            recargar();
            return;
        }

        $("#usuario_form")[0].reset();

        $("#mdltitulo").html("Editar Usuario");
        $("#btnGuardar").html("Actualizar");

        $("#usu_id").val(resp.data.usu_id);
        $("#usu_nom").val(resp.data.usu_nom);
        $("#usu_sesion").val(resp.data.usu_sesion);

        // La contraseña guardada NUNCA se muestra
        $("#usu_clave").val("").attr("placeholder", "Dejar en blanco si no desea cambiar");
        $("#lbl_clave").html("Nueva Contraseña");

        $("#modalmantenimiento").modal("show");

    }, "json").fail(function (xhr) {
        console.error(xhr.responseText);
        Swal.fire("Error", "No se pudo cargar el usuario.", "error");
    });
}


// ELIMINACIÓN LÓGICA (con confirmación)
function eliminar(usu_id) {

    Swal.fire({

        title: "¿Eliminar usuario?",
        text: "El usuario dejará de aparecer en el listado y no podrá iniciar sesión.",
        icon: "warning",

        showCancelButton: true,
        confirmButtonColor: "#DC3545",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        reverseButtons: true

    }).then(function (result) {

        if (result.isConfirmed) {

            $.post("../../controller/usuario.php?op=eliminar", { usu_id: usu_id }, function (resp) {

                if (resp.status === "success") {
                    Swal.fire("¡Eliminado!", resp.message, "success");
                } else {
                    Swal.fire("Atención", resp.message, "warning");
                }

                recargar();

            }, "json").fail(function (xhr) {
                console.error(xhr.responseText);
                Swal.fire("Error", "No se pudo eliminar el usuario.", "error");
            });
        }
    });
}


// NUEVO REGISTRO
$(document).on("click", "#btnnuevo", function () {

    $("#usuario_form")[0].reset();
    $("#usu_id").val("");

    $("#mdltitulo").html("Nuevo Registro");
    $("#btnGuardar").html("Guardar");
    $("#lbl_clave").html('Contraseña <span class="tx-danger">*</span>');
    $("#usu_clave").attr("placeholder", "Ingrese Contraseña");

    $("#modalmantenimiento").modal("show");
});


// Al cerrar el modal, la contraseña vuelve a quedar oculta
$(document).on("hidden.bs.modal", "#modalmantenimiento", function () {
    $("#usu_clave").attr("type", "password");
    $(".btn-ver-clave i").removeClass("fa-eye-slash").addClass("fa-eye");
});


// MOSTRAR / OCULTAR CONTRASEÑA
$(document).on("click", ".btn-ver-clave", function () {
    var input = $($(this).data("target"));
    var icono = $(this).find("i");
    var oculto = input.attr("type") === "password";

    input.attr("type", oculto ? "text" : "password");
    icono.toggleClass("fa-eye", !oculto).toggleClass("fa-eye-slash", oculto);
});


init();
