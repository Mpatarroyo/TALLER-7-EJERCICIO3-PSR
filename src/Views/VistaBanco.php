<?php

namespace Views;

use Models\Banco;

class VistaBanco
{
    public function mostrarResumen(Banco $banco): string
    {
        $clientes = $banco->getClientes();
        $todos = $personas = $empresas = $menores = '';
        $menor = $mayor = null;

        foreach ($clientes as $c) {
            $nombre = $c->getNombre();
            $todos .= '<li>' . $nombre . '</li>';

            if ($c->getTipo() === 'Persona') {
                $edad = $c->getEdad();
                $personas .= '<li>' . $nombre . ' - ' . $c->getIdentificacion() . '</li>';
                if ($edad < 18) {
                    $menores .= '<li>' . $nombre . '</li>';
                }
                if (!$menor || $edad < $menor->getEdad()) {
                    $menor = $c;
                }
                if (!$mayor || $edad > $mayor->getEdad()) {
                    $mayor = $c;
                }
            } elseif ($c->getTipo() === 'Empresa') {
                $empresas .= '<li>' . $nombre . ' - NIT: ' . $c->getNit() . ' - ' . $c->getRepresentante() . '</li>';
            }
        }

        $salida = "<h2 style='color: green;'>Clientes</h2><ul>" . $todos . '</ul>';
        $salida .= "<h2 style='color: green;'>Personas</h2><ul>" . $personas . '</ul>';
        $salida .= "<h2 style='color: green;'>Empresas</h2><ul>" . $empresas . '</ul>';
        $salida .= "<h2 style='color: green;'>Personas menores de edad</h2><ul>" . $menores . '</ul>';

        if ($menor && $mayor) {
            $salida .= "<h2 style='color: green;'>Personas de menor y mayor edad</h2><ul>";
            $salida .= '<li>' . $menor->getNombre() . ' - ' . $menor->getEdad() . '</li>';
            $salida .= '<li>' . $mayor->getNombre() . ' - ' . $mayor->getEdad() . '</li>';
            $salida .= '</ul>';
        }

        return $salida;
    }
}
