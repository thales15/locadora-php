<?php

class Cliente
{
    private $nome;
    private $cpf;

    public function __construct()
    {
        $this->nome = "Luis";
        $this->cpf = "123";
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }
    public function setCpf($cpf)
    {
        $this->cpf = $cpf;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getCpf()
    {
        return $this->cpf;
    }

}

?>