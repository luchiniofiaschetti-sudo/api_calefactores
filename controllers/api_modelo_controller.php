<?php

require_once __DIR__ . '/../models/api_modelo_model.php';

class ApiModeloController {

    private $modelo;

    public function __construct() {
        $this->modelo = new ModeloModelApi();
    }

    public function listarModelos($req, $res) {
        // Extraccion de variables
        $campo  = isset($req->query->campo) ? strtolower($req->query->campo) : null;
        $filtro = isset($req->query->filtro) ? $req->query->filtro : null;
        $sortBy = isset($req->query->sortBy) ? strtolower($req->query->sortBy) : null;
        $order  = strtolower($req->query->order ?? 'asc');
        
        // LOGICA DE PAGINACIÓN 
        $limite = null;
        $offset = null;
        
        if (isset($req->query->offset) || isset($req->query->limit)) {
            // Si mandan el limit lo usamos, sino por defecto mostramos 10
            $limite = isset($req->query->limit) && (int)$req->query->limit > 0 ? (int)$req->query->limit : 10;
            // Si mandan el offset lo usamos, sino por defecto empezamos desde el principio (0)
            $offset = isset($req->query->offset) && (int)$req->query->offset >= 0 ? (int)$req->query->offset : 0;
    }

        // Validacion
        $camposPermitidos = ['id_modelos', 'nombre', 'descripcion', 'categoria'];
        
        if ($campo && !in_array($campo, $camposPermitidos)) {
            return $res->json("El campo de filtrado '$campo' no existe", 400);
        }
        if ($sortBy && !in_array($sortBy, $camposPermitidos)) {
            return $res->json("El campo de ordenamiento '$sortBy' no existe", 400);
        }
        if ($sortBy && !in_array($order, ['asc', 'desc'])) {
            return $res->json("El criterio de ordenamiento no es correcto", 400);
        }

        // Cadena de decisiones impecable (Todos los servicios pueden paginar o no)       
        
        // CASO A: El Combo (Filtra, Ordena y Pagina)
        if ($campo && $filtro && $sortBy) {
            $modelos = $this->modelo->filtrarYOrdenar($campo, $filtro, $sortBy, $order, $limite, $offset);
        }
        // CASO B: Solo Filtrar (Filtra y Pagina)
        else if ($campo && $filtro) {
            $modelos = $this->modelo->filtrar($campo, $filtro, $limite, $offset);
        } 
        // CASO C: Solo Ordenar (Ordena y Pagina)
        else if ($sortBy) {
            $modelos = $this->modelo->listaPorCampoOrdenado($sortBy, $order, $limite, $offset);
        } 
        // CASO D: Por defecto (Pagina)
        else {
            $modelos = $this->modelo->getModelos($limite, $offset);
        }

        // Respuesta unificada final
        if ($modelos && count($modelos) > 0) {
            return $res->json($modelos, 200);
        } else {
            return $res->json([], 200); 
        }
    }

    public function listarCalefactoresPorModelo($req, $res) {
        $id = $req->params->id ?? null;
        
        if($id != null) {
            $calefactores = $this->modelo->getCalefactoresModeloId($id);
           
            if($calefactores && count($calefactores) > 0) {
                return $res->json($calefactores, 200);
            }else{
                return $res->json("No hay calefacotores en este modelo", 404);
            }
            
        }else {
            return $res->json("Error de datos", 400);
        }
    }

    public function obtenerModeloPorId($req, $res) {
        $id = $req->params->id ?? null;
        
        if($id != null) {
            $modeloItem = $this->modelo->getModeloById($id);

            if($modeloItem) {
                return $res->json($modeloItem, 200);
            } else {
                return $res->json("El modelo con ID = $id, no existe", 204);
            }

        } else {
            return $res->json("Error de datos: El ID es obligatorio", 400);
        }
    }

    public function agregarModelo($req, $res) {
        $nombre      = $req->body->nombre ?? null;
        $descripcion = $req->body->descripcion ?? null;
        $categoria   = $req->body->categoria ?? null;
        $imagen      = $req->body->imagen ?? null; // opcional
    
        if ($nombre && $descripcion && $categoria) {
            try {
                $agregado = $this->modelo->agregarModelo($nombre, $descripcion, $categoria, $imagen);
                return $res->json([
                    "message" => "Modelo agregado correctamente",
                    "id" => $agregado               // devolvemos objeto en vez de solo string a diferencia de los otros metodos
                ], 201);
            } catch (PDOException $e) {
                return $res->json([
                    "error" => "Error al insertar en la base de datos",
                    "detalle" => $e->getMessage() 
                ], 500);
            }
        } else {
            return $res->json([
                "error" => "Los campos 'nombre', 'descripcion' y 'categoria' son obligatorios"
            ], 400);
        }
    }
    

    public function modificarModelo($req, $res) {
        $id_modelo = $req->params->id_modelo ?? null;
        $nombre = $req->body->nombre ?? null;
        $descripcion = $req->body->descripcion ?? null;
        $categoria = $req->body->categoria ?? null;
        $imagen = $req->body->imagen ?? null;

        if($id_modelo != null) {
            if($nombre && $descripcion && $categoria) {
                $exito = $this->modelo->modificarModelo($id_modelo, $nombre, $descripcion, $categoria, $imagen);
                if($exito) {
                    return $res->json([ "message" => "Modelo modificado correctamente" ], 200);
                } else {
                    return $res->json("No se realizaron cambios en el modelo o el ID especificado no existe", 404);
                }
            } else {
                return $res->json("Error en los datos ingresados: los campos obligatorios estan vacios", 400);
            }
        } else {
            return $res->json("Error de datos: El parámetro ID es requerido para modificar el recurso", 400);
        }
    }

    public function eliminarModelo($req, $res) {
        $id_modelo = $req->params->id_modelo ?? null;
    
        if (!$id_modelo) {
            return $res->json("Error en id", 400);
        } else {
            $eliminado = $this->modelo->eliminarModelo($id_modelo);
            if ($eliminado > 0) {
                return $res->json([ "message" => "Eliminado con éxito" ], 200);
            } else {
                return $res->json("El ID especificado no existe", 404);
            }
        }
    }
    
}