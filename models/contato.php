<?php

class Contato {
    private $id;
    private $nome;
    private $email;
    private $telefone;

    public function __construct($nome, $email, $telefone, $id = null) {
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->id = $id;
    }

    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getTelefone() { return $this->telefone; }
}