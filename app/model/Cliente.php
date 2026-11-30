<?php

namespace App\Model;

use App\Config\Conexion;
use App\Traits\ValidadorTraitAjax;

class Cliente extends Conexion
{

    use ValidadorTraitAjax;
    private $cod_cliente;
    private $doc_identidad;
    private $razon_social;
    private $apellido;
    private $telefono;
    private $email;
    private $tipo_documento;
    private $estado;


    public function __construct()
    {
        parent::__construct();
    }


    public function verificarClienteExiste($doc_identidad, $cod_cliente = null)
    {
        if ($cod_cliente !== null) {
            $sentencia = "SELECT COUNT(*) FROM cliente WHERE doc_identidad = ? AND cod_cliente != ? AND estado = 1";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $doc_identidad);
            $count->bindValue(2, $cod_cliente);
        } else {
            $sentencia = "SELECT COUNT(*) FROM cliente WHERE doc_identidad = ? AND estado = 1";
            $count = $this->conexion->prepare($sentencia);
            $count->bindValue(1, $doc_identidad);
        }
        $count->execute();
        return $count->fetchColumn() > 0;
    }

    public function regDatosCliente(array $campos)
    {
        $tipoDoc = trim($campos[2] ?? '');
        $esJuridico = in_array($tipoDoc, ['J', 'G', 'P', 'C']);

        $camposAValidar = $esJuridico ? array_slice($campos, 0, 5) : $campos;
        $resultadoTrait = $this->validarPost($camposAValidar);

        if (is_array($resultadoTrait)) {
            if ($this->verificarClienteExiste($resultadoTrait[0])) {
                return json_encode(['status' => 'exists', 'message' => 'El cliente se encuentra registrado']);
            }

            $this->doc_identidad = $resultadoTrait[0];
            $this->razon_social = $resultadoTrait[1];
            $this->tipo_documento = $resultadoTrait[2];
            $this->telefono = $resultadoTrait[3];
            $this->email = strtolower($resultadoTrait[4]);
            $this->apellido = $esJuridico ? '' : $this->formatearPalabra($resultadoTrait[5]);
            $this->estado = 1;
        } else {
            return $resultadoTrait;
        }
        return $this->registrarCliente();
    }

    public function registrarCliente()
    {
        try {

            $sentencia = "INSERT INTO cliente (doc_identidad, razon_social, apellido, telefono,email,tipo_documento,estado) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $insert = $this->conexion->prepare($sentencia);
            $insert->bindValue(1, $this->doc_identidad);
            $insert->bindValue(2, $this->razon_social);
            $insert->bindValue(3, $this->apellido);
            $insert->bindValue(4, $this->telefono);
            $insert->bindValue(5, $this->email);
            $insert->bindValue(6, $this->tipo_documento);
            $insert->bindValue(7, $this->estado);
            $insert->execute();

            return json_encode(['status' => 'success', 'message' => 'El Cliente ha sido registrado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }


    public function editDatosCliente(array $campos)
    {
        $resultadoTrait = $this->validarPost($campos);

        if (is_array($resultadoTrait)) {

            if ($this->verificarClienteExiste($resultadoTrait[1], $resultadoTrait[0])) {
                return json_encode(['status' => 'exists', 'message' => 'El cliente se encuentra registrado']);
            }

            $this->cod_cliente = $resultadoTrait[0];
            $this->doc_identidad = $resultadoTrait[1];
            $this->razon_social = $resultadoTrait[2];
            $this->tipo_documento = $resultadoTrait[3];
            $this->telefono = $resultadoTrait[4];
            $this->email = strtolower($resultadoTrait[5]);
            $this->apellido = $this->formatearPalabra($resultadoTrait[6]);
            $this->estado = 1;
        } else {
            return $resultadoTrait;
        }

        return $this->editarCliente();
    }

    private function editarCliente()
    {
        try {
            $sentencia = "UPDATE `cliente` SET doc_identidad = ?, razon_social = ?, apellido = ?, telefono = ?, email = ?, tipo_documento = ? WHERE cod_cliente = ?";
            $update = $this->conexion->prepare($sentencia);

            $update->bindValue(1, $this->doc_identidad);
            $update->bindValue(2, $this->razon_social);
            $update->bindValue(3, $this->apellido);
            $update->bindValue(4, $this->telefono);
            $update->bindValue(5, $this->email);
            $update->bindValue(6, $this->tipo_documento);
            $update->bindValue(7, $this->cod_cliente);
            $update->execute();
            return json_encode(['status' => 'updated', 'message' => 'El Cliente ha sido editado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }


    public function obt_RegistrosClientes()
    {
        try {
            $sentencia = "SELECT * FROM cliente WHERE estado = 1";
            $select = $this->conexion->prepare($sentencia);
            $select->execute();
            $registros = json_encode($select->fetchAll(\PDO::FETCH_ASSOC));

            return $registros;
        } catch (\PDOException $e) {
            return [];
        }
    }

    public function elmDatosCliente(array $campos)
    {
        $resultadoTrait = $this->validarPost($campos);

        if (is_array($resultadoTrait)) {
            $this->cod_cliente = $resultadoTrait[0];
        } else {
            return $resultadoTrait;
        }

        return $this->eliminarCliente();
    }

    public function eliminarCliente()
    {
        try {
            $sentencia = "UPDATE `cliente` SET estado = 0 WHERE cod_cliente = ?";
            $delete = $this->conexion->prepare($sentencia);
            $delete->bindValue(1, $this->cod_cliente);
            $delete->execute();
            return json_encode(['status' => 'deleted', 'message' => 'El Cliente ha sido eliminado correctamente.']);
        } catch (\PDOException $e) {
            return json_encode(['status' => 'exception', 'message' => $e->getMessage()]);
        }
    }
}
