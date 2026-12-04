<?php

// Zona horaria del sistema (Paraguay)
date_default_timezone_set("America/Asuncion");

// Inicia la sesión una sola vez en toda la aplicación.
// Nombre propio de sesión: este sistema no comparte la sesión con otros
// proyectos que estén en el mismo servidor (ej: localhost).
if (session_status() === PHP_SESSION_NONE) {
    session_name("SISVENTAS_FINAL");
    session_start();
}

// Datos de conexión (config.php NO se sube al repositorio)
if (file_exists(__DIR__ . "/config.php")) {
    require_once(__DIR__ . "/config.php");
} else {
    require_once(__DIR__ . "/config.example.php");
}

class Conectar {

    protected $dbh;

    protected function Conexion() {

        try {

            $conectar = $this->dbh = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS
            );

            $conectar->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            // NOW() devuelve la hora de Paraguay aunque el hosting esté en otra zona horaria
            $conectar->exec("SET time_zone = '-03:00'");

            return $conectar;

        } catch (PDOException $e) {

            print "Error de conexión: " . $e->getMessage();
            die();
        }
    }

    public function set_names() {
        return $this->dbh->query("SET NAMES 'utf8mb4'");
    }

}

?>
