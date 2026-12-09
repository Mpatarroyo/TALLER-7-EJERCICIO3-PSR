<?php

namespace Models;

abstract class Cliente
{
    private $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }
    abstract public function getIdentificacion(): string;
    abstract public function getTipo(): string;
}
