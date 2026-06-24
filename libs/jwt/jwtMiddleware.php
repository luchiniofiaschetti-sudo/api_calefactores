<?php

require_once __DIR__ . '/jwt.php';

class JWTMiddleware extends Middleware{
    public function run($req, $res) {

        $autenticar = $_SERVER['HTTP_AUTHORIZATION'];
        $autenticar = explode(' ', $autenticar);
        if(count($autenticar) != 2) {
            return;
        }
        if($autenticar[0] != 'Bearer') {
            return;
        }

        $req->user = validateJWT($autenticar[1]);
        }   
    }