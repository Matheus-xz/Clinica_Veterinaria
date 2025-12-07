<?php

Class Tratamento {
    
    public $Codigo;
    public $Nome;
    public $Descricao;

    function __construct($codigo = null, $nome = null, $descricao = null)
    {
        $this->Codigo = $codigo;
        $this->Nome = $nome;
        $this->Descricao = $descricao;
    }

}
?>