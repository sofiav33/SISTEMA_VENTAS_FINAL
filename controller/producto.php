<?php

require_once("../config/conexion.php");
require_once("../model/Producto.php");

// Solo usuarios con sesión iniciada pueden usar este controlador
if (!isset($_SESSION["usu_id"])) {
    http_response_code(401);
    echo "Sesión no iniciada.";
    exit();
}

$producto = new Producto();

$op = isset($_GET["op"]) ? $_GET["op"] : "";

switch ($op) {

    case "listar":
        $datos = $producto->get_product();

        $data = Array();

        foreach($datos as $row){
            $sub_array = array();

            $sub_array[] = htmlspecialchars($row["prod_nom"]);
            $sub_array[] = '<button type="button" onClick="editar('.$row["prod_id"].');" id="'.$row["prod_id"].'" class="btn btn-outline-primary btn-icon"><div class="fa fa-edit"></div></button>';
            $sub_array[] = '<button type="button" onClick="eliminar('.$row["prod_id"].');" id="'.$row["prod_id"].'" class="btn btn-outline-danger btn-icon"><div class="fa fa-trash"></div></button>';

            $data[] = $sub_array;
        }

        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );

        echo json_encode($results);

    break;

    case "guardaryeditar":
        $prod_id  = isset($_POST["prod_id"]) ? trim($_POST["prod_id"]) : "";
        $prod_nom = isset($_POST["prod_nom"]) ? trim($_POST["prod_nom"]) : "";

        if ($prod_nom == "") {
            echo "Ingrese el nombre del producto.";
            break;
        }

        if (empty($prod_id)) {
            $ok = $producto->insert_product($prod_nom);
        } else {
            $ok = $producto->update_product($prod_id, $prod_nom);
        }

        echo $ok ? "OK" : "No se pudo guardar el producto.";
    break;

    case "mostrar":
        header('Content-Type: application/json; charset=utf-8');

        $datos = $producto->get_product_x_id($_POST["prod_id"] ?? 0);
        $output = array();

        if(is_array($datos)==true and count($datos)>0){
            foreach($datos as $row){
                $output["prod_id"] = $row["prod_id"];
                $output["prod_nom"] = $row["prod_nom"];
            }
        }

        echo json_encode($output);
    break;

    case "eliminar":
        $ok = $producto->delete_product($_POST["prod_id"] ?? 0);
        echo $ok ? "OK" : "El producto no existe o ya fue eliminado.";
    break;

    // Indicadores del Dashboard (consultas SQL, nada estático)
    case "totales":
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(array(
            "activos"   => $producto->total_activos(),
            "inactivos" => $producto->total_inactivos(),
            "total"     => $producto->total_productos()
        ));
    break;
}
?>
