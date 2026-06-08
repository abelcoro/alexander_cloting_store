<?php
/**
 * Funciones auxiliares de uso general.
 */
class Helpers
{
    /** Devuelve el cuerpo JSON de la petición como array asociativo. */
    public static function body(): array
    {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }

    /** Limpia un texto para evitar espacios sobrantes. */
    public static function clean($value): string
    {
        return trim((string) $value);
    }
}
