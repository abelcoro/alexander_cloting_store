<?php
/**
 * Controlador base. Todos los controladores heredan de aquí.
 * Centraliza el acceso a la base (PDO) y las respuestas JSON.
 */
class Controller
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::get();
    }

    /** Responde con JSON y un código HTTP. */
    protected function json($data, int $code = 200): void
    {
        http_response_code($code);
        echo json_encode($data);
        exit;
    }

    /** Atajo para respuestas de error. */
    protected function error(string $mensaje, int $code = 400): void
    {
        $this->json(['error' => $mensaje], $code);
    }

    /** Lee el cuerpo JSON de la petición. */
    protected function body(): array
    {
        return Helpers::body();
    }

    /** Exige que haya una sesión iniciada. */
    protected function requireAuth(): array
    {
        if (empty($_SESSION['usuario'])) {
            $this->error('No autenticado', 401);
        }
        return $_SESSION['usuario'];
    }

    /** Exige que el usuario tenga uno de los roles permitidos (por id_rol). */
    protected function requireRol(array $roles): array
    {
        $u = $this->requireAuth();
        if (!in_array((int) $u['id_rol'], $roles, true)) {
            $this->error('No tienes permisos para esta acción', 403);
        }
        return $u;
    }
}
