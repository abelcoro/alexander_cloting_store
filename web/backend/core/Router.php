<?php
/**
 * Enrutador sencillo para la API REST.
 *
 * Convención de URLs (después de backend/index.php):
 *   GET    /recurso              -> index()
 *   GET    /recurso/{id}         -> show($id)        (id numérico)
 *   GET    /recurso/{accion}     -> accion()         (texto: ej. auth/me)
 *   POST   /recurso              -> store()
 *   POST   /recurso/{accion}     -> accion()         (texto: ej. auth/login)
 *   PUT    /recurso/{id}         -> update($id)
 *   DELETE /recurso/{id}         -> destroy($id)
 */
class Router
{
    private array $map = [];

    /** Registra un recurso => clase controladora. */
    public function add(string $recurso, string $controlador): void
    {
        $this->map[$recurso] = $controlador;
    }

    public function dispatch(): void
    {
        $metodo = $_SERVER['REQUEST_METHOD'];

        // Ruta después de index.php (PATH_INFO) con respaldo en REQUEST_URI
        $path = $_SERVER['PATH_INFO'] ?? '';
        if ($path === '') {
            $uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $pos  = strpos($uri, 'index.php');
            $path = $pos !== false ? substr($uri, $pos + strlen('index.php')) : $uri;
        }

        $partes  = array_values(array_filter(explode('/', $path)));
        $recurso = $partes[0] ?? '';
        $segundo = $partes[1] ?? null;

        if ($recurso === '' || !isset($this->map[$recurso])) {
            http_response_code(404);
            echo json_encode(['error' => 'Ruta no encontrada']);
            return;
        }

        $clase = $this->map[$recurso];
        require_once dirname(__DIR__) . "/controllers/$clase.php";
        $ctrl = new $clase();

        $esId = $segundo !== null && ctype_digit((string) $segundo);

        // Acción con nombre (ej: auth/login, home/dashboard)
        if ($segundo !== null && !$esId) {
            if (method_exists($ctrl, $segundo)) {
                $ctrl->$segundo();
                return;
            }
            http_response_code(404);
            echo json_encode(['error' => 'Acción no encontrada']);
            return;
        }

        // Acciones REST estándar
        switch ($metodo) {
            case 'GET':    $esId ? $ctrl->show($segundo) : $ctrl->index(); break;
            case 'POST':   $ctrl->store(); break;
            case 'PUT':    $ctrl->update($segundo); break;
            case 'DELETE': $ctrl->destroy($segundo); break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
        }
    }
}
