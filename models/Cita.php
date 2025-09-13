<?php

namespace Model;

class Cita extends ActiveRecord {
    // BBDD
    protected static $tabla = 'citas';
    protected static $columnasDB = ['id', 'fecha', 'hora', 'usuarioId', 'nombreCliente'];

    public $id;
    public $fecha;
    public $hora;
    public $usuarioId;
    public $nombreCliente;

    public function __construct($args = []) {
        $this->id = $args['id'] ?? null;
        $this->fecha = $args['fecha'] ?? null;
        $this->hora = $args['hora'] ?? null;
        $this->usuarioId = $args['usuarioId'] ?? null;
        $this->nombreCliente = $args['nombreCliente'] ?? null;
    }
}