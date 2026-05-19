<?php

class Veiculo
{
    private $fabricante;
    private $modelo;
    private $ano;
    private $placa;
    private $cor;
    private $km;

    //set e get universal
    public function __set($atributo, $valor)
    {
        $this->$atributo = $valor;
    }

    public function __get($atributo)
    {
        return $this->$atributo;
    }


    /*

    public function setFabricante($fabricante)
    {
        $this->fabricante = $fabricante;
    }
    public function setModelo($modelo)
    {
        $this->modelo = $modelo;
    }
    public function setAno($ano)
    {
        $this->ano = $ano;
    }
    public function setPlaca($placa)
    {
        $this->placa = $placa;
    }
    public function setCor($cor)
    {
        $this->cor = $cor;
    }
    public function setkm($km)
    {
        $this->km = $km;
    }

    public function getFabricante()
    {
        return $this->modelo;
    }
    public function getModelo()
    {
        return $this->modelo;
    }
    public function getAno()
    {
        return $this->ano;
    }
    public function getPlaca()
    {
        return $this->placa;
    }
    public function getCor()
    {
        return $this->cor;
    }
    public function getKkm()
    {
        return $this->km;
    }

    */
}

?>