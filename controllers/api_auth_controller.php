<?php

require_once __DIR__. '/../models/api_modelo_usuario.php';
require_once __DIR__. '/../libs/jwt/jwt.php';

class ApiAuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login($req, $res) {
        $authorization = $req->authorization;

        //$authorization => "Basic user:pass"
        $auth = explode(' ', $authorization);
        if (count($auth) != 2 || $auth[0] !== 'Basic') {

            header("WWW-Authenticate: Basic realm='Get a token'");
            return $res->json("Autenticación no valida", 401);
        }

        $auth = base64_decode($auth[1]); 
        $user_pass = explode(":", $auth);
        if (count($user_pass) != 2) {

            return $res->json("Autenticación no valida", 401);
        }

        $user = $user_pass[0];
        $password = $user_pass[1];

        $userFromDB = $this->userModel->getByUser($user);
        
        if(!$userFromDB || !password_verify($password, $userFromDB->contraseña)) {
            return $res->json("Usuario o contraseña incorrecta", 401);
        }

        $payload = [
            'sub' => $userFromDB->id_usuario,
            'usuario' => $userFromDB->email,
            'roles' => [$userFromDB->rol, ''], 
            'exp' => time() + 3600
        ];

        return $res->json(createJWT($payload), 200);
    }
}