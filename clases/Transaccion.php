<?php

class Transaccion{

    public $tipo;
    public $cuenta;
    public $valor;
    public $fecha;

    public function __construct($tipo,$cuenta,$valor,$fecha){

        $this->tipo=$tipo;
        $this->cuenta=$cuenta;
        $this->valor=$valor;
        $this->fecha=$fecha;

    }

}

?> 