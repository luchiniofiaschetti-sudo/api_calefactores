<?php

require_once __DIR__ . '/../config.php';

class Model {

    // Propiedad protegida para almacenar la instancia de la conexión PDO accesible por los hijos
    protected $db;
    
    private static $deployed = false;

    public function __construct() {

        try {
            $this->db = new PDO("mysql:host=" . MYSQL_HOST . ";charset=utf8", MYSQL_USER, MYSQL_PASS);
            // Configuramos PDO para que, ante cualquier fallo de sintaxis o conexión, lance una excepción manejable
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Evaluamos si la propiedad estática sigue en "false". 
            if (!self::$deployed) {
                $this->deploy();      
                // Cambiamos el estado a "true". Si después se instancia otro Modelo, 
                self::$deployed = true;
            }
            $this->db->query("USE `" . MYSQL_DB . "`");
        } catch (PDOException $e) {
            die("Error crítico de conexión o despliegue: " . $e->getMessage());
        }
    }

    private function deploy() {
        $this->db->query("CREATE DATABASE IF NOT EXISTS `" . MYSQL_DB . "` CHARACTER SET utf8 COLLATE utf8_general_ci;");
        $this->db->query("USE `" . MYSQL_DB . "`");
        $query = $this->db->query('SHOW TABLES');
        $tables = $query->fetchAll();

        if (count($tables) == 0) {
            
            $sql = "
                -- Crear tabla modelos
                CREATE TABLE modelos (
                    id_modelo INT(11) NOT NULL AUTO_INCREMENT,
                    nombre VARCHAR(25) NOT NULL,
                    descripcion TEXT,
                    categoria VARCHAR(100) NOT NULL,
                    imagen VARCHAR(255) DEFAULT NULL,
                    PRIMARY KEY (id_modelo)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    
                -- Crear tabla calefactores con sus respectivas restricciones y claves foráneas
                CREATE TABLE calefactores (
                    id_calefactor INT(11) NOT NULL AUTO_INCREMENT,
                    id_modelo INT(11) NOT NULL,
                    nombre VARCHAR(25) NOT NULL,
                    tipo VARCHAR(15) NOT NULL,
                    potencia INT(10) UNSIGNED NOT NULL,
                    peso DECIMAL(10,2) UNSIGNED NOT NULL,
                    precio DECIMAL(10,2) UNSIGNED NOT NULL,
                    stock INT(11) NOT NULL,
                    -- Definimos por defecto la fecha y hora del sistema para evitar problemas de inserción
                    fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    PRIMARY KEY (id_calefactor),
                    KEY fk_modelo (id_modelo),
                    -- Vinculamos la tabla calefactores con modelos mediante una clave foránea en cascada
                    CONSTRAINT fk_modelo FOREIGN KEY (id_modelo) REFERENCES modelos (id_modelo) ON DELETE CASCADE ON UPDATE CASCADE
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    
                -- Crear tabla usuarios para el control de accesos y roles
                CREATE TABLE usuarios (
                    id_usuario INT(11) NOT NULL AUTO_INCREMENT,
                    nombre VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    contraseña VARCHAR(255) NOT NULL,
                    rol VARCHAR(20) DEFAULT NULL,
                    PRIMARY KEY (id_usuario)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8;
    
                -- Insertar registros iniciales de prueba en la tabla de modelos
                INSERT INTO modelos (id_modelo, nombre, descripcion, categoria, imagen) VALUES
                (2, 'Orban plus', 'Linea premium de bajo consumo', 'domestico', 'assets/img/domestico.jpeg'),
                (3, 'inulocal', 'Excelente para espacios modernos', 'comercial', 'assets/img/comercial.jpeg'),
                (4, 'termoblock', 'Pensados para galpones o espacios amplios', 'industrial', 'assets/img/industrial.jpeg');
    
                -- Insertar registros iniciales en la tabla de calefactores vinculados a los modelos anteriores.
                -- CAMBIO REALIZADO: Reemplazamos la fecha '0000-00-00' inválida del primer registro por NOW() 
                -- para saltar la restricción del Modo Estricto de los servidores MySQL modernos de XAMPP.
                INSERT INTO calefactores (id_calefactor, id_modelo, nombre, tipo, potencia, peso, precio, stock, fecha_creacion) VALUES
                (6, 2, 'XLM', 'Gas', 2500, '60.50', '455999.99', 12, NOW()),
                (7, 2, 'EcoHome', 'Gas', 2000, '8.00', '400000.00', 25, '2026-05-01 00:00:00'),
                (8, 2, 'Domus', 'Electrico', 1500, '7.00', '350000.00', 15, '2026-05-04 00:00:00'),
                (9, 3, 'Comerk', 'Electrico', 1300, '5.00', '270000.00', 17, '2026-05-09 14:15:00'),
                (10, 3, 'OrbanPesado', 'Gas', 2500, '8.00', '400320.00', 6, '2026-05-09 14:16:17'),
                (11, 4, 'CalderaMax', 'Gas', 10000, '45.00', '1000000.00', 3, '2026-05-09 14:17:38'),
                (12, 4, 'IndustrialPro', 'Gas', 10000, '50.00', '1200000.00', 3, '2026-05-09 14:18:44');
    
                -- Insertar un usuario administrador inicial con contraseña ya encriptada mediante password_hash() de PHP
                INSERT INTO usuarios (id_usuario, nombre, email, contraseña, rol) VALUES
                (1, 'webadmin', 'webadmin@gmail', '$2y$10$2DVOET6GnefFcseh0wr3Q.fDEhHhVFLy2eRrZnXs6S6gm1OXrBQUi', 'administrador');
            ";
            $this->db->exec($sql);
        }
    }
}
