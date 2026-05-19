<?php

class Locacao
{
    private $dataEntrega;
    private $horaEntrega;
    private $valor;
    private $cliente;
    private $veiculo;

    public function setCliente($cliente)
    {
        $this->cliente = $cliente;
    }
    public function getCliente()
    {
        return $this->cliente;
    }

    public function setVeiculo($veiculo)
    {
        $this->veiculo = $veiculo;
    }
    public function getVeiculo()
    {
        return $this->veiculo;
    }

    public function setDataEntrega($dataEntrega)
    {
        $this->dataEntrega = $dataEntrega;
    }

    public function setHoraEntrega($horaEntrega)
    {
        $this->horaEntrega = $horaEntrega;
    }

    public function setValor($valor)
    {
        $this->valor = $valor;
    }
    public function getDataEntrega()
    {
        return $this->dataEntrega;
    }
    public function getHoraEntrega()
    {
        return $this->horaEntrega;
    }
    public function getValor()
    {
        return $this->valor;
    }


}

?>