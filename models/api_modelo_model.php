<?php

require_once __DIR__ . '/api_model.php';

class ModeloModelApi extends Model {

    public function getModelos ($limit, $offset) {
        $sql = "SELECT * FROM modelos";
        if ($limit !== null && $offset!== null){
            $sql .= " limit $limit offset $offset";
        }
        $query = $this->db->prepare($sql);
        $query->execute();
        $modelos = $query->fetchAll(PDO::FETCH_OBJ);
        return $modelos;
    }

    public function getModeloById($id) {
        $query = $this->db->prepare("SELECT * FROM modelos WHERE id_modelo = ?");
        $query->execute([$id]);
        $modelo = $query->fetch(PDO::FETCH_OBJ);
        return $modelo;
    }

    public function agregarModelo($nombre, $descripcion, $categoria, $imagen) {
        $query = $this->db->prepare('INSERT INTO modelos (nombre, descripcion, categoria, imagen) VALUES (?,?,?,?)');
        $query->execute([$nombre, $descripcion, $categoria, $imagen]);
        return $this->db->lastInsertId();
    }

    public function modificarModelo($id_modelo, $nombre, $descripcion, $categoria, $imagen) {
        $query = $this->db->prepare('UPDATE modelos SET nombre = ?, descripcion = ?, categoria = ?, imagen = ? WHERE id_modelo = ?');
        $modificado = $query->execute([$nombre, $descripcion, $categoria, $imagen, $id_modelo]);
        return $modificado;
    }

    public function eliminarModelo($id_modelo) {
        $query = $this->db->prepare("DELETE FROM modelos WHERE id_modelo = ?");
        $query->execute([$id_modelo]);
        return $query->rowCount();
    }

    public function getCalefactoresModeloId($id) {
        $query = $this->db->prepare("SELECT * FROM calefactores WHERE id_modelo = ?");
        $query->execute([$id]);
        $modelo = $query->fetchAll(PDO::FETCH_OBJ);
        return $modelo;
    }

    public function listaPorCampoOrdenado($campo, $ordenamiento, $limit, $offset) {
        $sql = "SELECT * FROM modelos ORDER BY $campo $ordenamiento";
        if ($limit !== null && $offset!== null){
            $sql .= " limit $limit offset $offset";
        }
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    }

    public function filtrar($campo, $filtro, $limit, $offset) {
        $sql = "SELECT * FROM modelos WHERE $campo = ?";
        if ($limit !== null && $offset!== null){
            $sql .= " limit $limit offset $offset";
        }
        $query = $this->db->prepare($sql);
        $query->execute([$filtro]);
        $lista = $query->fetchAll(PDO::FETCH_OBJ);
        return $lista;
    }

    public function filtrarYOrdenar($campo, $filtro, $sortBy, $order, $limit, $offset) {
        $sql = "SELECT * FROM modelos WHERE $campo = ? ORDER BY $sortBy $order";
        if ($limit !== null && $offset!== null){
            $sql .= " limit $limit offset $offset";
        }
        $query = $this->db->prepare($sql);
        $query->execute([$filtro]);
        return $query->fetchAll(PDO::FETCH_OBJ);
    }
}