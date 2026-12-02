<?php

namespace App\Model;

use App\Config\Conexion;
use App\Traits\ValidadorTraitAjax;
use App\Traits\ExpRegexTrait;

class Vehiculo extends Conexion
{
    use ValidadorTraitAjax;
    use ExpRegexTrait;
    private $cod_vehiculo;
    private $placa;
    private $color;
    private $anio;
    private $anchura;
    private $altura;
    private $peso_max;
    private $cod_modelo;
    private $estado;


    public function __construct()
    {
        parent::__construct();
    }


    public function verificarVehiculoDuplicado($placa, $cod_vehiculo = null)
    {
        $placa = strtoupper($placa);
        if ($cod_vehiculo === null) {
            $sentencia = "SELECT COUNT(*) FROM vehiculo WHERE placa = ? AND estado = 1;";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $placa);
        } else {
            $sentencia = "SELECT COUNT(*) FROM vehiculo WHERE placa = ? AND cod_vehiculo != ? AND estado = 1;";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $placa);
            $count->bindValue(2, $cod_vehiculo);
        }
        $count->execute();
        return $count->fetchColumn() > 0;
    }

    public function regDatosVehiculo(array $campos, array $patrones)
    {

        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {

                if ($this->verificarVehiculoDuplicado($datosLimpiados[0])) {
                    return json_encode(['status' => 'exists', 'message' => 'El Vehiculo se encuentra registrado']);
                }
                $this->placa = strtoupper($datosLimpiados[0]);
                $this->color = $this->formatearPalabra($datosLimpiados[1]);
                $this->anio = $datosLimpiados[2];
                $this->anchura = $datosLimpiados[3];
                $this->altura = $datosLimpiados[4];
                $this->peso_max = $datosLimpiados[5];
                $this->cod_modelo = $datosLimpiados[6];
                $this->estado = 1;
            }
        }

        return $this->registrarVehiculo();
    }

    private function registrarVehiculo()
    {
        try {
            $sentencia = "INSERT INTO vehiculo (placa, color, anio, anchura, altura, peso_max, cod_modelo, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $insert = $this->conexion->prepare($sentencia);

            $insert->bindValue(1, $this->placa);
            $insert->bindValue(2, $this->color);
            $insert->bindValue(3, $this->anio);
            $insert->bindValue(4, $this->anchura);
            $insert->bindValue(5, $this->altura);
            $insert->bindValue(6, $this->peso_max);
            $insert->bindValue(7, $this->cod_modelo);
            $insert->bindValue(8, $this->estado);

            $insert->execute();

            return json_encode(['status' => 'success', 'message' => 'El Vehiculo ha sido registrado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }

    public function obt_RegistrosVehiculos()
    {
        try {
            $sentencia = "SELECT vehiculo.* , modelo.nombre AS nombremodelo
                            FROM vehiculo
                            INNER JOIN modelo
                            ON vehiculo.cod_modelo = modelo.cod_modelo
                            WHERE vehiculo.estado= 1;";
            $select = $this->conexion->prepare($sentencia);
            $select->execute();
            $vehiculos = $select->fetchAll(\PDO::FETCH_ASSOC);

            $sentencia = "SELECT cod_modelo, nombre 
                        FROM modelo
                        WHERE estado = 1;";
            $select = $this->conexion->prepare($sentencia);
            $select->execute();
            $modelos = $select->fetchAll(\PDO::FETCH_ASSOC);

            return json_encode(['vehiculos' => $vehiculos, 'modelos' => $modelos]);
        } catch (\PDOException $e) {
            return [];
        }
    }
    public function actDatosVehiculo(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {

                if ($this->verificarVehiculoDuplicado($datosLimpiados[1], $datosLimpiados[7])) {
                    return json_encode(['status' => 'exists', 'message' => 'El Vehiculo se encuentra registrado']);
                }
                $this->cod_vehiculo = $datosLimpiados[0];
                $this->placa = strtoupper($datosLimpiados[1]);
                $this->color = $this->formatearPalabra($datosLimpiados[2]);
                $this->anio = $datosLimpiados[3];
                $this->anchura = $datosLimpiados[4];
                $this->altura = $datosLimpiados[5];
                $this->peso_max = $datosLimpiados[6];
                $this->cod_modelo = $datosLimpiados[7];
            }
        }

        return $this->actualizarVehiculo();
    }

    private function actualizarVehiculo()
    {
        try {
            $sentencia = "UPDATE `vehiculo` SET placa = ?, color = ?, anio = ?, anchura = ?, altura = ?, peso_max = ?, cod_modelo = ? WHERE cod_vehiculo = ?";
            $update = $this->conexion->prepare($sentencia);

            $update->bindValue(1, $this->placa);
            $update->bindValue(2, $this->color);
            $update->bindValue(3, $this->anio);
            $update->bindValue(4, $this->anchura);
            $update->bindValue(5, $this->altura);
            $update->bindValue(6, $this->peso_max);
            $update->bindValue(7, $this->cod_modelo);
            $update->bindValue(8, $this->cod_vehiculo);

            $update->execute();
            return json_encode(['status' => 'updated', 'message' => 'El Vehiculo ha sido actualizado correctamente.']);
        } catch (\PDOException $e) {
            return  json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }

    public function elmDatosVehiculo(array $campos, array $patrones)
    {
        $datosLimpiados = $this->validarPost($campos);
        if (!is_array($datosLimpiados)) {
            return $datosLimpiados;
        } else {
            $evaluacionDatos = $this->ExplorarDatos($datosLimpiados, $patrones);
            if (!is_bool($evaluacionDatos)) {
                return $evaluacionDatos;
            } else {
                $this->cod_vehiculo = $datosLimpiados[0];
            }
        }
        return $this->eliminarVehiculo();
    }

    private function eliminarVehiculo()
    {
        try {
            $sentencia = "UPDATE `vehiculo` SET estado = 0 WHERE cod_vehiculo = ?";
            $delete = $this->conexion->prepare($sentencia);

            $delete->execute([$this->cod_vehiculo]);

            return json_encode(['status' => 'deleted', 'message' => 'El Vehiculo ha sido eliminado correctamente.']);
        } catch (\PDOException $e) {
            return  json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }
}
