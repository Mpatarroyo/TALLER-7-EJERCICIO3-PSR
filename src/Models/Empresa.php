<?php

namespace Models;

class Empresa extends Cliente
{
    private $nit;
    private $representante;

    public function __construct(string $nit, string $representante, string $nombre)
    {
        parent::__construct($nombre);
        $this->nit = $nit;
        $this->representante = $representante;
    }

    public function getNit(): string
    {
        return $this->nit;
    }

    public function setNit(string $nit)
    {
        $this->nit = $nit;
    }

    public function getRepresentante(): string
    {
        return $this->representante;
    }

    public function setRepresentante(string $representante)
    {
        $this->representante = $representante;
    }

    public function getIdentificacion(): string
    {
        return $this->nit;
    }

    public function getTipo(): string
    {
        return 'Empresa';
    }
}
