<?php
// models/Produtos.php

class Produto {
    private ?int $id;
    private string $nome;
    private float $preco;
    private ?string $imagem; // O "?" permite que o valor seja nulo (NULL)

    public function __construct(string $nome, float $preco, ?string $imagem = '', ?int $id = null) {
        $this->nome   = $nome;
        $this->preco  = $preco;
        $this->imagem = $imagem;
        $this->id     = $id;
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getPreco(): float { return $this->preco; }
    public function getImagem(): ?string { return $this->imagem; }
}