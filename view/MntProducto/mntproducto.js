var tabla;

function init() {

    $("#producto_form").on("submit", function(e) {
        guardaryeditar(e);
    });
}

$(document).ready(function() {

    tabla = $('#producto_data').DataTable({

        processing: true,
        serverSide: false,

        dom: 'frtip',

        ajax: {
            url: '../../controller/producto.php?op=listar',
            type: 'GET',
            dataType: 'json',

            error: function(xhr) {
                console.error(xhr.responseText);
            }
        },

        destroy: true,
        responsive: false,
        info: true,
        pageLength: 10,

        order: [[0, 'asc']],

        language: {
            processing: "Procesando...",
            lengthMenu: "Mostrar _MENU_ registros",
            zeroRecords: "No se encontraron resultados",
            emptyTable: "Ningún dato disponible",
            info: "Mostrando un total de _TOTAL_ registros",
            infoEmpty: "Mostrando un total de 0 registros",
            infoFiltered: "(filtrado de _MAX_ registros)",
            search: "Buscar:",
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


function guardaryeditar(e) {

    e.preventDefault();

    if ($.trim($("#prod_nom").val()) === "") {
        Swal.fire('Atención', 'Ingrese el nombre del producto.', 'warning');
        return;
    }

    var formData = new FormData($("#producto_form")[0]);

    $.ajax({

        url: "../../controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function(respuesta) {

            if (respuesta.trim() === "OK") {

                $('#producto_form')[0].reset();

                $("#modalmantenimiento").modal('hide');

                tabla.ajax.reload(null, false);

                Swal.fire(
                    'Correcto',
                    'El producto se guardó correctamente.',
                    'success'
                );

            } else {

                Swal.fire(
                    'Atención',
                    respuesta,
                    'warning'
                );
            }
        },

        error: function(xhr) {

            console.error(xhr.responseText);

            Swal.fire(
                'Error',
                'No se pudo guardar el producto.',
                'error'
            );
        }
    });
}


function editar(prod_id) {

    $.post(
        "../../controller/producto.php?op=mostrar",
        {prod_id: prod_id},

        function(data) {

            $("#mdltitulo").html("Editar Producto");
            $("#btnGuardar").html("Actualizar");

            $("#prod_id").val(data.prod_id);
            $("#prod_nom").val(data.prod_nom);

            $("#modalmantenimiento").modal('show');

        },
        "json"
    ).fail(function(xhr) {

        console.error(xhr.responseText);

        Swal.fire(
            'Error',
            'No se pudo cargar el producto.',
            'error'
        );
    });
}


function eliminar(prod_id) {

    Swal.fire({

        title: '¿Eliminar producto?',
        text: '¿Está seguro/a de que desea eliminar este registro?',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',

        reverseButtons: true

    }).then(function(result) {

        if (result.isConfirmed) {

            $.ajax({

                url: "../../controller/producto.php?op=eliminar",

                type: "POST",

                data: {
                    prod_id: prod_id
                },

                success: function(respuesta) {

                    console.log("Respuesta:", respuesta);

                    if (respuesta.trim() === "OK") {

                        Swal.fire(
                            '¡Eliminado!',
                            'El producto se eliminó correctamente.',
                            'success'
                        );

                        tabla.ajax.reload(null, false);

                    } else {

                        Swal.fire(
                            'Atención',
                            'No se encontró el producto o no pudo eliminarse: ' + respuesta,
                            'warning'
                        );
                    }
                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    Swal.fire(
                        'Error',
                        'No se pudo eliminar el producto. Revisá el error del servidor.',
                        'error'
                    );
                }
            });
        }
    });
}


$(document).on("click", "#btnnuevo", function() {

    $("#producto_form")[0].reset();

    $("#prod_id").val("");

    $("#mdltitulo").html("Nuevo Registro");
    $("#btnGuardar").html("Guardar");

    $("#modalmantenimiento").modal('show');
});


init();