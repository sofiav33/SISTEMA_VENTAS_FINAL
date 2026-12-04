<?php

class Producto extends Conectar {

    // OBTENER TODOS LOS PRODUCTOS ACTIVOS
    public function get_product() {

        $conectar = parent::Conexion();

        parent::set_names();

        $sql = "SELECT *
                FROM tm_producto
                WHERE est = 1
                ORDER BY prod_id ASC";

        $sql = $conectar->prepare($sql);
        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // OBTENER PRODUCTO POR ID
    public function get_product_x_id($prod_id) {

        $conectar = parent::Conexion();

        parent::set_names();

        $sql = "SELECT *
                FROM tm_producto
                WHERE prod_id = ?";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);

        $sql->execute();

        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }


    // INSERTAR NUEVO PRODUCTO
    public function insert_product($prod_nom) {

        $conectar = parent::Conexion();

        parent::set_names();

        $sql = "INSERT INTO tm_producto
                (prod_id, prod_nom, fech_crea, fech_modi, fech_elim, est)
                VALUES
                (NULL, ?, NOW(), NULL, NULL, 1)";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $prod_nom, PDO::PARAM_STR);

        return $sql->execute();
    }


    // ACTUALIZAR PRODUCTO
    public function update_product($prod_id, $prod_nom) {

        $conectar = parent::Conexion();

        parent::set_names();

        $sql = "UPDATE tm_producto
                SET
                    prod_nom = ?,
                    fech_modi = NOW()
                WHERE prod_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $prod_nom, PDO::PARAM_STR);
        $sql->bindValue(2, $prod_id, PDO::PARAM_INT);

        return $sql->execute();
    }


    // ELIMINAR PRODUCTO (ELIMINACIÓN LÓGICA)
    public function delete_product($prod_id) {

        $conectar = parent::Conexion();

        parent::set_names();

        $sql = "UPDATE tm_producto
                SET
                    est = 0,
                    fech_elim = NOW()
                WHERE prod_id = ?
                AND est = 1";

        $sql = $conectar->prepare($sql);

        $sql->bindValue(1, $prod_id, PDO::PARAM_INT);

        $sql->execute();

        return $sql->rowCount() > 0;
    }

    // ===== INDICADORES PARA EL DASHBOARD =====

    // CANTIDAD DE PRODUCTOS ACTIVOS (est = 1)
    public function total_activos() {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_producto WHERE est = 1");
        $sql->execute();

        return (int) $sql->fetchColumn();
    }


    // CANTIDAD DE PRODUCTOS INACTIVOS (est = 0)
    public function total_inactivos() {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_producto WHERE est = 0");
        $sql->execute();

        return (int) $sql->fetchColumn();
    }


    // CANTIDAD TOTAL DE PRODUCTOS REGISTRADOS
    public function total_productos() {

        $conectar = parent::Conexion();
        parent::set_names();

        $sql = $conectar->prepare("SELECT COUNT(*) FROM tm_producto");
        $sql->execute();

        return (int) $sql->fetchColumn();
    }

}

?>
