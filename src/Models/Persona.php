<?php

namespace Models;

class Persona extends Cliente
{
    private $cedula;
    private $edad;

    public function __construct(string $cedula, int $edad, string $nombre)
    {
        parent::__construct($nombre);
        $this->cedula = $cedula;
        $this->edad = $edad;
    }

    public function getIdentificacion(): string
    {
        return $this->cedula;
    }

    public function getEdad(): int
    {
        return $this->edad;
    }

    public function cumplirAnios(): void
    {
        $this->edad++;
    }

    public function getTipo(): string
    {
        return 'Persona';
    }
}
