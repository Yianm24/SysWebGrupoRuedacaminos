<?php

namespace App\Traits;

trait ExpRegexTrait
{

    private $patrones = [
        // solo-letras: Solo letras (incluye tildes y ñ) y espacios
        'solo-letras' => '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u',

        // formato-placa: Solo letras y números
        'formato-placa' => '/^[a-zA-Z\d]+$/',

        // solo-numeros: Solo números
        'solo-numeros' => '/^\d+$/',

        // numeros-decimales: Números con opcionales separadores/decimales
        'numeros-decimales' => '/^[0-9]+([.,][0-9]+)*$/',

        'numeros-decimales-rango' => '/^[0-9]{1,3}([.,][0-9]{1,2})?$/',

        // correo-electronico: Formato estándar de email sin espacios
        'correo-electronico' => '/^[^\s@]+@[^\s@]+\.[^\s@]+$/',

        // letra-num-ceb: Letras, números o caracteres especiales ASCII
        'letra-num-ceb' => '/^[a-zA-Z0-9\s!-\/:-?\[-`{-~]+$/',

        'numeros-cuatro' => '/^\d{4}$/'
    ];

    public function ExplorarDatos($datosAValidar, array $patronesAUsar)
    {
        if (!is_array($datosAValidar)) {
            return json_encode(['status' => 'error', 'message' => "El tipo de dato entregado para evaluar es incorrecto."]); 
        } else {
            $indiceArrayPatrones = 0;
            foreach ($datosAValidar as $dato) {

                if (!$this->ValidarDatos($this->patrones[$patronesAUsar[$indiceArrayPatrones]], $dato)) {
                    return json_encode(['status' => 'error', 'message' => "El campo con el valor '$dato' no cumple con el formato requerido"]);
                }
                $indiceArrayPatrones++;
            }
            return true;
        }
    }

    private function ValidarDatos(string $patron, string $dato): bool
    {
        return preg_match($patron, $dato) === 1;
    }
}
