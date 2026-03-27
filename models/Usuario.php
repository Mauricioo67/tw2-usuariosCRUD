<?php
/**
 * Nombre: johny mauricio mita gutierrez
 * Modificación: Verificación de métodos de acceso a datos para usuarios.
 * Fecha: 26/03/2026
 */
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private PDO $db;

    /**
     * Constructor: Inicializa la conexión a la base de datos al instanciar el modelo.
     */
    public function __construct() {
        $this->db = getDB();
    }

    /**
     * Obtiene todos los usuarios ordenados por el ID de forma descendente.
     * @return array Lista de usuarios.
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM usuarios ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    /**
     * Busca un usuario por su ID único.
     * @param int $id El ID del usuario.
     * @return array|null Los datos del usuario o null si no existe.
     */
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Crea un nuevo registro de usuario.
     * @return int El ID del usuario recién creado.
     */
    public function create(string $nombre, string $apellido, string $correo, ?string $celular): int {
        // Uso de sentencias preparadas para evitar Inyección SQL
        $stmt = $this->db->prepare(
            "INSERT INTO usuarios (nombre, apellido, correo, celular) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$nombre, $apellido, $correo, $celular]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Actualiza los datos de un usuario existente.
     * @return bool True si la operación fue exitosa.
     */
    public function update(int $id, string $nombre, string $apellido, string $correo, ?string $celular): bool {
        $stmt = $this->db->prepare(
            "UPDATE usuarios SET nombre = ?, apellido = ?, correo = ?, celular = ? WHERE id = ?"
        );
        return $stmt->execute([$nombre, $apellido, $correo, $celular, $id]);
    }

    /**
     * Elimina un usuario por su ID.
     * @return bool True si la eliminación fue exitosa.
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Valida si un correo electrónico ya existe en la base de datos.
     * @param string $email El correo a buscar.
     * @param int|null $excludeId ID opcional para excluir de la búsqueda (útil al editar).
     * @return bool True si el correo ya existe.
     */
    public function emailExists(string $email, ?int $excludeId = null): bool {
        if ($excludeId) {
            // Verifica si el correo existe, ignorando al usuario actual
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
            $stmt->execute([$email, $excludeId]);
        } else {
            // Verifica duplicidad general
            $stmt = $this->db->prepare("SELECT id FROM usuarios WHERE correo = ?");
            $stmt->execute([$email]);
        }
        return (bool)$stmt->fetch();
    }
}