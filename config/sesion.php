<?php
/*
 * Protección de páginas internas.
 * Se incluye al inicio de cada vista (Dashboard, Productos, Usuarios).
 * Si no hay sesión iniciada, redirige al Login.
 */
require_once(__DIR__ . "/conexion.php");

if (!isset($_SESSION["usu_id"])) {
    header("Location: ../../index.php");
    exit();
}
?>
