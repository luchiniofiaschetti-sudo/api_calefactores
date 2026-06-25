<?php

require_once __DIR__ . '/api_model.php';

class UserModel extends Model{

    public function get($id) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE id = ?');
        $query->execute([$id]);
        $user = $query->fetch(PDO::FETCH_OBJ);
        return $user;
    }

    public function getByUser($user) {
        $query = $this->db->prepare('SELECT * FROM usuarios WHERE nombre = ?');
        $query->execute([$user]);
        $user = $query->fetch(PDO::FETCH_OBJ);
        return $user;
    }
    
    public function getAll() {
        $query = $this->db->prepare('SELECT * FROM usuarios');
        $query->execute();
        $users = $query->fetchAll(PDO::FETCH_OBJ);
        return $users;
    }

    function insert($name, $password) {
        $query = $this->db->prepare('INSERT INTO usuarios (email, password) VALUES (?,?)');
        $query->execute([$name, $password]);
        return $this->db->lastInsertId();
    }
}