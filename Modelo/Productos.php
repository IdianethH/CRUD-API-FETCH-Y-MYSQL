<?php
require_once "conexion.php";

class Producto {
    private DB $db;

    public string $codigo   = "";
    public string $producto = "";
    public float  $precio   = 0;
    public int    $cantidad = 0;

    public function __construct() {
        $this->db = DB::getInstance();
    }

    public function validar(): array {
        $errores = [];
        if (empty($this->codigo))   $errores[] = "El código es obligatorio.";
        if (empty($this->producto)) $errores[] = "El nombre del producto es obligatorio.";
        if ($this->precio <= 0)     $errores[] = "El precio debe ser mayor a 0.";
        if ($this->cantidad < 1)    $errores[] = "La cantidad mínima al registrar es 1.";
        return $errores;
    }

    public function validarEdicion(): array {
        $errores = [];
        if (empty($this->codigo))   $errores[] = "El código es obligatorio.";
        if (empty($this->producto)) $errores[] = "El nombre del producto es obligatorio.";
        if ($this->precio <= 0)     $errores[] = "El precio debe ser mayor a 0.";
        if ($this->cantidad < 0)    $errores[] = "La cantidad no puede ser negativa.";
        return $errores;
    }

    public function guardar(): array {
        $errores = $this->validar();
        if (!empty($errores)) {
            return ["success" => false, "message" => "Errores de validación.", "errors" => $errores];
        }

        // Verificar código duplicado al registrar un nuevo producto
        $existe = $this->db->query(
            "SELECT id FROM productos WHERE codigo = ?",
            [$this->codigo]
        )->fetch();

        if ($existe) {
            return ["success" => false, "message" => "El código ya está registrado.", "errors" => []];
        }

        $this->db->insertSeguro(
            "INSERT INTO productos (codigo, producto, precio, cantidad) VALUES (?, ?, ?, ?)",
            [$this->codigo, $this->producto, $this->precio, $this->cantidad]
        );

        return ["success" => true, "message" => "Producto guardado correctamente.", "accion" => "guardar"];
    }

    public function editar(int $id): array {
        $errores = $this->validarEdicion();
        if (!empty($errores)) {
            return ["success" => false, "message" => "Errores de validación.", "errors" => $errores];
        }

        // CONTROL DE DUPLICADOS EN EDICIÓN: Valida si el código ya lo posee OTRO registro
        $existe = $this->db->query(
            "SELECT id FROM productos WHERE codigo = ? AND id != ?",
            [$this->codigo, $id]
        )->fetch();

        if ($existe) {
            return ["success" => false, "message" => "El código ingresado ya está en uso por otro producto.", "errors" => []];
        }

        // Ejecutar la actualización en la BD
        $this->db->updateSeguro(
            "UPDATE productos SET codigo=?, producto=?, precio=?, cantidad=? WHERE id=?",
            [$this->codigo, $this->producto, $this->precio, $this->cantidad, $id]
        );

        // Confirmar la existencia del registro para manejar envíos sin cambios de campos
        $verificarId = $this->db->query("SELECT id FROM productos WHERE id = ?", [$id])->fetch();

        if ($verificarId) {
            return ["success" => true, "message" => "Producto modificado correctamente.", "accion" => "modificar"];
        }
        return ["success" => false, "message" => "No se encontró el producto solicitado.", "errors" => []];
    }

    public function buscar(string $termino): array {
        $stmt = $this->db->query(
            "SELECT * FROM productos WHERE codigo LIKE ? OR producto LIKE ?",
            ["%$termino%", "%$termino%"]
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listar(): array {
        return $this->db->query("SELECT * FROM productos ORDER BY id DESC")
                        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar(int $id): array {
        $filas = $this->db->updateSeguro(
            "DELETE FROM productos WHERE id = ?",
            [$id]
        );

        if ($filas > 0) {
            return ["success" => true, "message" => "Producto eliminado correctamente.", "accion" => "eliminar"];
        }
        return ["success" => false, "message" => "No se encontró el producto.", "errors" => []];
    }
}