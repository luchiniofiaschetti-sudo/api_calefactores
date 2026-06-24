======================================================================
API REST - CATALOGO DE MODELOS
======================================================================
API REST desarrollada para la consulta, filtrado, ordenamiento y 
gestión de modelos del sistema.

----------------------------------------------------------------------
1. COMO CONSUMIR LA API
----------------------------------------------------------------------
* Clonar el repositorio dentro de la carpeta "htdocs" de XAMPP.
* Iniciar los servicios de Apache y MySQL desde el panel de XAMPP.
* Utilizar Postman para realizar las pruebas de los endpoints.

URL Base:
http://localhost/api_calefactores/api/modelos

----------------------------------------------------------------------
2. BASE DE DATOS
----------------------------------------------------------------------
La base de datos es compartida con la entrega anterior 

Nota: Si la base de datos no existe en el localhost, el sistema la 
creará automáticamente sola.

Estructura de la tabla principal:

CREATE TABLE modelos (
    id_modelo INT(11) NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(25) NOT NULL,
    descripcion TEXT,
    categoria VARCHAR(100) NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    PRIMARY KEY (id_modelo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

----------------------------------------------------------------------
3. AUTENTICACION Y SEGURIDAD
----------------------------------------------------------------------
Los endpoints de escritura (POST y PUT) están protegidos mediante el 
GuardMiddleware y requieren obligatoriamente un token JWT válido.

Pasos para autenticarse:
1. Realizar una solicitud GET al endpoint "/usuarios" (Simula el login).
2. La API devolverá el token JWT correspondiente.
3. Enviar dicho token en la cabecera (Header) de cada petición protegida:
   Authorization: Bearer <tu_token_jwt_aqui>

* Si el token no se envía, es inválido o expiró, la API responderá 
  automáticamente con un código 401 Unauthorized.

----------------------------------------------------------------------
4. ENDPOINTS DEL SISTEMA
----------------------------------------------------------------------

##  Tabla de Endpoints

| Endpoint                    | Método | Descripción                                                                 | Autenticación |
|-----------------------------|--------|-----------------------------------------------------------------------------|---------------|
| `/modelos`                  | GET    | Lista todos los modelos. Soporta **filtrado**, **ordenamiento** y **paginación** mediante parámetros de query (`campo`, `filtro`, `sortBy`, `order`, `limit`, `offset`). | No            |
| `/modelos/:id`              | GET    | Obtiene un modelo específico por su **ID**.                                | No            |
| `/modelos/:id/calefactores` | GET    | Devuelve todos los calefactores asociados al modelo indicado.               | No            |
| `/modelos`                  | POST   | Agrega un nuevo modelo al catálogo. Campos obligatorios: `nombre`, `descripcion`, `categoria`. Campo opcional: `imagen`. | **Sí (JWT)**  |
| `/modelos/:id`              | PUT    | Modifica un modelo existente por su **ID**. Requiere enviar todos los campos (`nombre`, `descripcion`, `categoria`, `imagen`). | **Sí (JWT)**  |
| `/auth/login`               | GET    | Endpoint de autenticación. Recibe credenciales en **Basic Auth** y devuelve un **token JWT** válido por 1 hora. | No            |


==> GET /modelos
Devuelve la lista completa de modelos. Por defecto viene con valores de paginado predeterminados (limit=10, offset=0).
La paginación se activa únicamente si se envían los parámetros 
"limit" o "offset" por la URL.

Parámetros de Query disponibles:
- campo:   Columna por la cual filtrar (id, nombre, descripcion, categoria).
           Ejemplo: &campo=categoria
- filtro:  Valor exacto que se desea buscar en la columna filtrada.
           Ejemplo: &filtro=calefactor
- sortBy:  Campo por el cual ordenar los registros del catálogo.
           Ejemplo: &sortBy=nombre
- order:   Dirección del ordenamiento: asc o desc (Por defecto asc).
           Ejemplo: &order=desc
- limit:   Cantidad máxima de registros a retornar por página.
           Ejemplo: &limit=10
- offset:  Cantidad de registros iniciales a omitir (Comienza en 0).
           Ejemplo: &offset=0

Ejemplos de consultas en Postman:
* Listar todo (Por defecto):
  GET http://localhost/api_calefactores/api/modelos
* Solo ordenamiento:
  GET http://localhost/api_calefactores/api/modelos?sortBy=nombre&order=asc
* Solo filtrado:
  GET http://localhost/api_calefactores/api/modelos?campo=categoria&filtro=calefactor
* Combo completo (Filtro + Orden):
  GET http://localhost/api_calefactores/api/modelos?campo=categoria&filtro=calefactor&sortBy=nombre&order=desc
* Paginación directa (Limit-Offset):
  GET http://localhost/api_calefactores/api/modelos?limit=5&offset=10


==> GET /modelos/:id
Retorna los datos de un modelo específico de forma detallada mediante su ID.
Ejemplo:
GET http://localhost/api_calefactores/api/modelos/3


==> GET /modelos/:id/calefactores
Trae todos los calefactores asociados estrictamente al ID del modelo solicitado.
Ejemplo:
GET http://localhost/api_calefactores/api/modelos/3/calefactores


==> POST /modelos
Agrega un nuevo modelo al catálogo. Requiere Token JWT en el Header.


{
    "nombre": "Pro Max",
    "descripcion": "Excelente para ambientes grandes.",
    "categoria": "industrial",
    "imagen": ""
}


==> PUT /modelos/:id
Actualiza la totalidad de los datos de un modelo existente. Requiere Token JWT en el Header.

Ejemplo URL:
PUT http://localhost/api_calefactores/api/modelos/3

{
    "nombre": "Pro Max 2",
    "descripcion": "Excelente para ambientes grandes.",
    "categoria": "industrial",
    "imagen": ""
}

----------------------------------------------------------------------
5. CODIGOS DE RESPUESTA HTTP
----------------------------------------------------------------------
La API utiliza los siguientes códigos estándar del protocolo HTTP:

* 200 OK           -> Operación exitosa. Datos procesados y retornados correctamente.
* 201 Created      -> Recurso creado con éxito en la base de datos (utilizado en POST).
* 400 Bad Request  -> Datos de entrada inválidos, faltan campos obligatorios o las columnas de query no pertenecen a la lista blanca.
* 401 Unauthorized -> Intento de acceso a un endpoint protegido sin token, vencido o inválido.
* 404 Not Found    -> El recurso solicitado (ID o endpoint) no existe en el sistema.
======================================================================