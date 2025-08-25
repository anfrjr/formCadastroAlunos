<?php

class Router
{
    private $rotas = [];
    public function addRota($rota, $file, $metodo)
    {
        $this->rotas[$rota] = [
            'file' => $file,
            'metodo' => $metodo
        ];
    }
    public function run($rota)
    {
        if (!array_key_exists($rota, $this->rotas)) {
            return null;
        }
        require_once $this->rotas[$rota]["file"];
        call_user_func($this->rotas[$rota]['metodo']);
    }
}


?>