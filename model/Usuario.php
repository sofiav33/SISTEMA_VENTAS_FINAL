<?php

class Usuario extends Conectar {

    // LISTAR / BUSCAR USUARIOS ACTIVOS (est = 1)
    // Si $buscar tiene texto, filtra por nombre o nombre de sesión
    public function get_usuario($buscar = "") {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, fech_crea, fech_modi, est
                FROM tm_usuario
                WHERE est = 1
                AND (usu_nom LIKE ? OR usu_sesion LIKE ?)
                ORDER BY usu_id ASC";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, "%" . $buscar . "%", PDO::PARAM_STR);
        $sql->bindValue(2, "%" . $buscar . "%", PDO::PARAM_STR);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // OBTENER USUARIO POR ID (sin devolver la contraseña)
    public function get_usuario_x_id($usu_id) {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion
                FROM tm_usuario
                WHERE usu_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->fetch(PDO::FETCH_ASSOC);
    }


    // REGISTRAR USUARIO (contraseña con password_hash, est = 1, fech_crea = NOW())
    public function insert_usuario($usu_nom, $usu_sesion, $usu_clave) {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "INSERT INTO tm_usuario
                (usu_id, usu_nom, usu_sesion, usu_clave, fech_crea, fech_modi, fech_elim, est)
                VALUES
                (NULL, ?, ?, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
        $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
        $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT), PDO::PARAM_STR);

        return $sql->execute();
    }


    // ACTUALIZAR USUARIO (la contraseña solo cambia si se escribe una nueva)
    public function update_usuario($usu_id, $usu_nom, $usu_sesion, $usu_clave = "") {

        $conectar = parent::Conexion();
        parent::set_names();

        if ($usu_clave !== "") {

            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?,
                        usu_sesion = ?,
                        usu_clave = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ?
                    AND est = 1";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(3, password_hash($usu_clave, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $sql->bindValue(4, $usu_id, PDO::PARAM_INT);

        } else {

            $sql = "UPDATE tm_usuario
                    SET usu_nom = ?,
                        usu_sesion = ?,
                        fech_modi = NOW()
                    WHERE usu_id = ?
                    AND est = 1";

            $sql = $conectar->prepare($sql);
            $sql->bindValue(1, $usu_nom, PDO::PARAM_STR);
            $sql->bindValue(2, $usu_sesion, PDO::PARAM_STR);
            $sql->bindValue(3, $usu_id, PDO::PARAM_INT);
        }

        return $sql->execute();
    }


    // ELIMINAR USUARIO (eliminación lógica: est = 0 y fech_elim = NOW())
    public function delete_usuario($usu_id) {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "UPDATE tm_usuario
                SET est = 0,
                    fech_elim = NOW()
                WHERE usu_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->rowCount() > 0;
    }


    // VERIFICAR SI EL NOMBRE DE SESIÓN YA ESTÁ REGISTRADO
    // ($usu_id permite excluir al propio usuario cuando se edita)
    public function existe_sesion($usu_sesion, $usu_id = 0) {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT COUNT(*)
                FROM tm_usuario
                WHERE usu_sesion = ?
                AND est = 1
                AND usu_id <> ?";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion, PDO::PARAM_STR);
        $sql->bindValue(2, $usu_id, PDO::PARAM_INT);
        $sql->execute();

        return $sql->fetchColumn() > 0;
    }


    // CANTIDAD DE USUARIOS ACTIVOS (para habilitar el registro del primer usuario)
    public function total_usuarios_activos() {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_usuario WHERE est = 1");
        $sql->execute();

        return (int) $sql->fetchColumn();
    }


    // LOGIN: busca el usuario ACTIVO y verifica la contraseña con password_verify
    public function login($usu_sesion, $usu_clave) {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = "SELECT usu_id, usu_nom, usu_sesion, usu_clave
                FROM tm_usuario
                WHERE usu_sesion = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);
        $sql->bindValue(1, $usu_sesion, PDO::PARAM_STR);
        $sql->execute();

        $usuario = $sql->fetch(PDO::FETCH_ASSOC);

        if ($usuario && password_verify($usu_clave, $usuario["usu_clave"])) {
            unset($usuario["usu_clave"]);
            return $usuario;
        }

        return false;
    }

}

?>
