<?php

namespace App\Controller;

use App\Model\Modelo;
use App\Model\Marca;

$modelo = new Modelo();
$marca = new Marca();
$solicitud = $_POST['tipoSolicitud'] ?? '';

switch ($solicitud) {
    case 'registrar':
        /* if ($modelo->verificarModeloDuplicado($_POST['nombre_modelo'], $_POST['marca'],$_POST['cod_modelo'])) {
            header("Location: ?url=modelo&status=exists");
            exit();
        } */
        $datosAjax = json_decode(json_encode($_POST['datos']),true);
        $patronesAUsar = ['solo-letras','solo-numeros'];
        
        $resultado = $modelo->regDatosModelo([$datosAjax['nombre_modelo'],$datosAjax['cod_marca']],$patronesAUsar);
        echo $resultado;
        exit();
                
    break;
    case 'actualizar':
       
        /* if ($modelo->verificarModeloDuplicado($_POST['nombre_modelo'], $_POST['marca'],$_POST['cod_modelo'])) {
            header("Location: ?url=modelo&status=exists");
            exit();
        } */
        $datosAjax = json_decode(json_encode($_POST['datos']),true);
        $patronesAUsar = ['solo-numeros','solo-letras','solo-numeros'];  
        $resultado = $modelo->actDatosModelo([$datosAjax['cod_modelo'],$datosAjax['nombre_modelo'],$datosAjax['cod_marca']],$patronesAUsar);
        
        echo $resultado;
        exit();
            
    break;
    case 'eliminar':
        $patronesAUsar = ['solo-numeros'];
        $resultado = $modelo->elmDatosModelo([$_POST['datos']['cod_modelo']],$patronesAUsar);
        
        echo $resultado;
        exit();
    break;
    case 'consultar':
        $resultado = $modelo->obt_RegistrosModelo();
        echo $resultado;
        exit();
    break;
}

include 'app/view/layout/header.php';
include 'app/view/modelo/modeloView.php';
include 'app/view/layout/footer.php';
