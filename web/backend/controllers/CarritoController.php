<?php
/**
 * El carrito se gestiona en el navegador (localStorage) desde el frontend.
 * Este controlador queda disponible por si se desea persistir el carrito en sesión.
 */
class CarritoController extends Controller
{
    /** GET /carrito -> devuelve el carrito guardado en sesión (si existe). */
    public function index(): void
    {
        $this->json(['items' => $_SESSION['carrito'] ?? []]);
    }

    /** POST /carrito  { items } -> guarda el carrito en sesión. */
    public function store(): void
    {
        $d = $this->body();
        $_SESSION['carrito'] = $d['items'] ?? [];
        $this->json(['ok' => true]);
    }
}
