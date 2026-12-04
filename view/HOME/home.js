// =========================================================
// DASHBOARD: indicadores obtenidos con consultas SQL
// (controller/producto.php?op=totales)
// =========================================================

var grafico = null;

function porcentaje(valor, total) {
    return total > 0 ? Math.round((valor * 100) / total) : 0;
}

function cargarTotales() {

    $.post("../../controller/producto.php?op=totales", {}, function (data) {

        var activos   = parseInt(data.activos, 10)   || 0;
        var inactivos = parseInt(data.inactivos, 10) || 0;
        var total     = parseInt(data.total, 10)     || 0;

        // Tarjetas
        $("#lbl_activos").text(activos);
        $("#lbl_inactivos").text(inactivos);
        $("#lbl_total").text(total);

        // Resumen
        $("#lbl_total_dona").text(total);
        $("#ley_activos").text(activos);
        $("#ley_inactivos").text(inactivos);
        $("#pct_activos").text(porcentaje(activos, total) + "%");
        $("#pct_inactivos").text(porcentaje(inactivos, total) + "%");

        dibujarGrafico(activos, inactivos);

    }, "json").fail(function (xhr) {
        console.error(xhr.responseText);
    });
}

function dibujarGrafico(activos, inactivos) {

    var datos = (activos + inactivos) > 0 ? [activos, inactivos] : [0, 0];

    if (grafico) {
        grafico.data.datasets[0].data = datos;
        grafico.update();
        return;
    }

    grafico = new Chart(document.getElementById("graficoProductos"), {
        type: "doughnut",
        data: {
            labels: ["Activos", "Inactivos"],
            datasets: [{
                data: datos,
                backgroundColor: ["#23BF08", "#DC3545"],
                borderWidth: 2
            }]
        },
        options: {
            cutoutPercentage: 60,
            responsive: false,
            legend: { display: false }
        }
    });
}

// Fecha y hora en vivo
function reloj() {
    var ahora = new Date();
    var dd = ("0" + ahora.getDate()).slice(-2);
    var mm = ("0" + (ahora.getMonth() + 1)).slice(-2);
    var hh = ("0" + ahora.getHours()).slice(-2);
    var mi = ("0" + ahora.getMinutes()).slice(-2);
    $("#lbl_fecha").text(dd + "/" + mm + "/" + ahora.getFullYear());
    $("#lbl_hora").text(hh + ":" + mi + " hs");
}

$(document).ready(function () {

    cargarTotales();
    reloj();

    setInterval(reloj, 1000 * 30);
    setInterval(cargarTotales, 1000 * 30);   // se actualiza sola cada 30 s

    $("#btnActualizar").on("click", cargarTotales);
});
