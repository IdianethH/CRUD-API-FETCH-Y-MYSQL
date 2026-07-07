<?php
class DB {
    private static $instancia = null;
    private $conexion;

    private function __construct() {
        $host = "localhost";
        $db   = "productosdb";
        $user = "root";
        $pass = "";  // contraseña de WAMP (normalmente vacía)

        try {
            $this->conexion = new PDO(
                "mysql:host=$host;dbname=$db;charset=utf8",
                $user, $pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            die(json_encode(["success" => false, "message" => "Error BD: " . $e->getMessage()]));
        }
    }

    public static function getInstance(): DB {
        if (self::$instancia === null) {
            self::$instancia = new DB();
        }
        return self::$instancia;
    }

    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function insertSeguro(string $sql, array $params = []): int {
        $this->query($sql, $params);
        return (int) $this->conexion->lastInsertId();
    }

    public function updateSeguro(string $sql, array $params = []): int {
        $stmt = $this->query($sql, $params);
        return $stmt->rowCount();
    }
}