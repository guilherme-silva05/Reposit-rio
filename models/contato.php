<?php
// models/Contato.php

class Contato {
    // Propriedades privadas por segurança
    private $id;
    private $nome;
    private $email;
    private $telefone;

    // O construtor monta o objeto quando o criamos
    public function __construct($nome, $email, $telefone, $id = null) {
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->id = $id;
    }

    // Métodos "Getters" para acessar os dados com segurança
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getTelefone() { return $this->telefone; }
}