<?php

namespace Controllers;

use Models\Banco;
use Models\Empresa;
use Models\Persona;
use Views\VistaBanco;

class BancoController
{
    private VistaBanco $vista;

    public function __construct(VistaBanco $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarBanco(): string
    {
        $banco = new Banco('Bancolombia');

        $banco->adCliente(new Persona('1101696717', 28, 'Manuel Elkin Patarroyo'));
        $banco->adCliente(new Persona('1103547841', 26, 'Omar Daniel Sanchez'));
        $banco->adCliente(new Persona('1124815974', 17, 'Sara Daniela Hernandez'));
    
        $banco->adCliente(new Empresa('112222222-1', 'Miguel Angel Infante', 'Idatel Telecominicaciones S.A.S'));
      
        return $this->vista->mostrarResumen($banco);
    }
}
