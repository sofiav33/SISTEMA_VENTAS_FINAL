<?php

require_once("../config/conexion.php");
require_once("../model/Usuario.php");

$usuario = new Usuario();

$op = isset($_GET["op"]) ? $_GET["op"] : "";

// Respuesta JSON estándar del módulo
function responder($status, $message, $extra = array()) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(array("status" => $status, "message" => $message), $extra));
}

// Operaciones que se pueden usar SIN sesión (pantalla de Login)
$publicas = array("acceso", "salir", "primer_usuario", "guardaryeditar");

if (!in_array($op, $publicas) && !isset($_SESSION["usu_id"])) {
    http_response_code(401);
    responder("error", "Sesión no iniciada.");
    exit();
}

switch ($op) {

    // ========== LISTAR Y BUSCAR (solo est = 1) ==========
    case "listar":

        $buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
        $datos  = $usuario->get_usuario($buscar);
        $data   = array();
        $n      = 1;

        foreach ($datos as $row) {

            $sub_array = array();

            $sub_array[] = $n++;
            $sub_array[] = htmlspecialchars($row["usu_nom"]);
            $sub_array[] = htmlspecialchars($row["usu_sesion"]);
            $sub_array[] = $row["fech_crea"] ? date("d/m/Y H:i", strtotime($row["fech_crea"])) : "-";
            $sub_array[] = $row["fech_modi"] ? date("d/m/Y H:i", strtotime($row["fech_modi"])) : "-";
            $sub_array[] = '<span class="badge badge-success">Activo</span>';
            $sub_array[] =
                '<button type="button" onClick="editar(' . $row["usu_id"] . ');" class="btn btn-primary btn-icon btn-sm mg-r-5" title="Editar"><div><i class="fa fa-pencil"></i></div></button>' .
                '<button type="button" onClick="eliminar(' . $row["usu_id"] . ');" class="btn btn-danger btn-icon btn-sm" title="Eliminar"><div><i class="fa fa-trash"></i></div></button>';

            $data[] = $sub_array;
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ));

    break;


    // ========== REGISTRAR O EDITAR ==========
    case "guardaryeditar":

        $usu_id     = isset($_POST["usu_id"]) ? trim($_POST["usu_id"]) : "";
        $usu_nom    = isset($_POST["usu_nom"]) ? trim($_POST["usu_nom"]) : "";
        $usu_sesion = isset($_POST["usu_sesion"]) ? trim($_POST["usu_sesion"]) : "";
        $usu_clave  = isset($_POST["usu_clave"]) ? $_POST["usu_clave"] : "";

        // Sin sesión solo se permite registrar el PRIMER usuario del sistema
        if (!isset($_SESSION["usu_id"])) {
            if (!empty($usu_id) || $usuario->total_usuarios_activos() > 0) {
                http_response_code(401);
                responder("error", "Sesión no iniciada.");
                break;
            }
        }

        // Campos obligatorios
        if ($usu_nom === "" || $usu_sesion === "") {
            responder("error", "Complete los campos obligatorios: nombre y nombre de sesión.");
            break;
        }

        if (strlen($usu_nom) > 150 || strlen($usu_sesion) > 150) {
            responder("error", "El nombre y el nombre de sesión admiten hasta 150 caracteres.");
            break;
        }

        if (preg_match('/\s/', $usu_sesion)) {
            responder("error", "El nombre de sesión no debe contener espacios.");
            break;
        }

        // El nombre de sesión no puede repetirse
        if ($usuario->existe_sesion($usu_sesion, (int) $usu_id)) {
            responder("error", "El nombre de sesión \"" . $usu_sesion . "\" ya se encuentra registrado.");
            break;
        }

        if (empty($usu_id)) {

            // NUEVO: la contraseña es obligatoria
            if ($usu_clave === "") {
                responder("error", "Ingrese la contraseña.");
                break;
            }
            if (strlen($usu_clave) < 4) {
                responder("error", "La contraseña debe tener al menos 4 caracteres.");
                break;
            }

            $ok = $usuario->insert_usuario($usu_nom, $usu_sesion, $usu_clave);
            responder($ok ? "success" : "error",
                      $ok ? "Usuario registrado correctamente." : "No se pudo registrar el usuario.");

        } else {

            // EDICIÓN: la contraseña solo se cambia si se escribe una nueva
            if ($usu_clave !== "" && strlen($usu_clave) < 4) {
                responder("error", "La nueva contraseña debe tener al menos 4 caracteres.");
                break;
            }

            $ok = $usuario->update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave);

            // Si el usuario editó su propio nombre, se actualiza la sesión
            if ($ok && $usu_id == $_SESSION["usu_id"]) {
                $_SESSION["usu_nom"]    = $usu_nom;
                $_SESSION["usu_sesion"] = $usu_sesion;
            }

            responder($ok ? "success" : "error",
                      $ok ? "Usuario actualizado correctamente." : "No se pudo actualizar el usuario.");
        }

    break;


    // ========== MOSTRAR (cargar datos en el modal de edición) ==========
    case "mostrar":

        $datos = $usuario->get_usuario_x_id($_POST["usu_id"] ?? 0);

        if ($datos) {
            responder("success", "", array("data" => $datos));
        } else {
            responder("error", "El usuario no existe o fue eliminado.");
        }

    break;


    // ========== ELIMINAR (lógico: est = 0, fech_elim = NOW()) ==========
    case "eliminar":

        $usu_id = (int) ($_POST["usu_id"] ?? 0);

        if ($usu_id == $_SESSION["usu_id"]) {
            responder("error", "No puede eliminar el usuario con el que inició sesión.");
            break;
        }

        $ok = $usuario->delete_usuario($usu_id);
        responder($ok ? "success" : "error",
                  $ok ? "Usuario eliminado correctamente." : "El usuario no existe o ya fue eliminado.");

    break;


    // ========== LOGIN ==========
    case "acceso":

        $usu_sesion = isset($_POST["usu_sesion"]) ? trim($_POST["usu_sesion"]) : "";
        $usu_clave  = isset($_POST["usu_clave"]) ? $_POST["usu_clave"] : "";

        if ($usu_sesion === "" || $usu_clave === "") {
            responder("error", "Ingrese el nombre de usuario y la contraseña.");
            break;
        }

        // Solo usuarios activos (est = 1) y contraseña verificada con password_verify()
        $datos = $usuario->login($usu_sesion, $usu_clave);

        if ($datos) {
            session_regenerate_id(true);
            $_SESSION["usu_id"]     = $datos["usu_id"];
            $_SESSION["usu_nom"]    = $datos["usu_nom"];
            $_SESSION["usu_sesion"] = $datos["usu_sesion"];

            responder("success", "Bienvenido/a, " . $datos["usu_nom"] . ".");
        } else {
            responder("error", "Usuario o contraseña incorrectos, o el usuario está inactivo.");
        }

    break;


    // ========== ¿EXISTE ALGÚN USUARIO? (habilita el registro inicial) ==========
    case "primer_usuario":

        responder("success", "", array("habilitado" => $usuario->total_usuarios_activos() == 0));

    break;


    // ========== CERRAR SESIÓN ==========
    case "salir":

        $_SESSION = array();

        if (ini_get("session.use_cookies")) {
            $p = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        }

        session_destroy();

        header("Location: ../index.php");
        exit();

    break;

}

?>
