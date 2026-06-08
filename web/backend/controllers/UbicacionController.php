<?php
class UbicacionController extends Controller
{
    /** GET /ubicacion/info -> datos de contacto/ubicación de la tienda */
    public function info(): void
    {
        $this->json([
            'nombre'    => 'Alexander Clothing Store',
            'direccion' => 'La Paz, Bolivia',
            'telefono'  => '+591 72071232',
            'horario'   => 'Jueves y Domingo — 7:00 a 21:00',
            'lat'       => -16.498997,
            'lon'       => -68.1660254,
        ]);
    }
}
