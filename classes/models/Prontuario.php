<?php

Class Pronturario {

    public $Animal;
    public $Tratamento;
    public $DataTratamento;
    public $Descricao

    function __construct($animal = null, $tratamento = null, $dataTratamento = null, $descricao = null)
    {
        $this->Animal = $animal;
        $this->Tratamento = $tratamento;
        $this->DataTratamento = $dataTratamento;
        $this->Descricao = $descricao;
    }
}
?>