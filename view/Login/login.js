// =========================================================
// LOGIN
// =========================================================

// Mostrar / ocultar contraseña
$(document).on("click", ".btn-ver-clave, .btn-ver-clave-addon", function () {
    var input = $($(this).data("target"));
    var icono = $(this).find("i");

    if (input.attr("type") === "password") {
        input.attr("type", "text");
        icono.removeClass("fa-eye").addClass("fa-eye-slash");
    } else {
        input.attr("type", "password");
        icono.removeClass("fa-eye-slash").addClass("fa-eye");
    }
});

// Iniciar sesión
$("#login_form").on("submit", function (e) {

    e.preventDefault();

    var usu_sesion = $.trim($("#login_sesion").val());
    var usu_clave  = $("#login_clave").val();

    if (usu_sesion === "" || usu_clave === "") {
        Swal.fire("Atención", "Ingrese el nombre de usuario y la contraseña.", "warning");
        return;
    }

    $("#btnIngresar").prop("disabled", true);

    $.post("controller/usuario.php?op=acceso",
        { usu_sesion: usu_sesion, usu_clave: usu_clave },
        function (resp) {
            if (resp.status === "success") {
                window.location.href = "view/HOME/";
            } else {
                Swal.fire("Acceso denegado", resp.message, "error");
                $("#login_clave").val("").focus();
            }
        }, "json")
        .fail(function (xhr) {
            console.error(xhr.responseText);
            Swal.fire("Error", "No se pudo conectar con el servidor.", "error");
        })
        .always(function () {
            $("#btnIngresar").prop("disabled", false);
        });
});

// ---------------------------------------------------------
// Registro del PRIMER usuario (solo si la tabla no tiene
// usuarios activos). Usa el mismo formulario y el mismo
// controlador del módulo de usuarios.
// ---------------------------------------------------------
$.post("controller/usuario.php?op=primer_usuario", {}, function (resp) {
    if (resp.habilitado) {
        $("#bloquePrimerUsuario").show();
    }
}, "json");

$("#btnPrimerUsuario").on("click", function (e) {
    e.preventDefault();
    $("#usuario_form")[0].reset();
    $("#usu_id").val("");
    $("#mdltitulo").html("Nuevo Registro");
    $("#lbl_clave").html('Contraseña <span class="tx-danger">*</span>');
    $("#usu_clave").attr("placeholder", "Ingrese Contraseña");
    $("#modalmantenimiento").modal("show");
});

$("#usuario_form").on("submit", function (e) {

    e.preventDefault();

    $.ajax({
        url: "controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: new FormData($("#usuario_form")[0]),
        contentType: false,
        processData: false,
        dataType: "json",
        success: function (resp) {
            if (resp.status === "success") {
                $("#modalmantenimiento").modal("hide");
                $("#bloquePrimerUsuario").hide();
                $("#login_sesion").val($("#usu_sesion").val());
                Swal.fire("Correcto", resp.message + " Ya puede iniciar sesión.", "success");
            } else {
                Swal.fire("Atención", resp.message, "warning");
            }
        },
        error: function (xhr) {
            console.error(xhr.responseText);
            Swal.fire("Error", "No se pudo registrar el usuario.", "error");
        }
    });
});
