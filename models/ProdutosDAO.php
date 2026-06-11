<?php
// models/ProdutosDAO.php
require_once __DIR__ . '/Produtos.php';

class ProdutosDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        try {
            $stmt = $this->pdo->query("SELECT id, nome, preco, imagem FROM produtos ORDER BY nome");
            $linhas = $stmt->fetchAll();

            $lista = [];
            foreach ($linhas as $linha) {
                // CORRIGIDO: O "?? ''" garante que se a imagem for NULL, ela vira uma string vazia
                $lista[] = new Produto(
                    $linha['nome'], 
                    (float)$linha['preco'], 
                    $linha['imagem'] ?? '', 
                    (int)$linha['id']
                );
            }
            return $lista;
        } catch (PDOException $e) {
            return [];
        }
    }

    public function inserir(Produto $produto): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO produtos (nome, preco, imagem) VALUES (?, ?, ?)");
            return $stmt->execute([
                $produto->getNome(),
                $produto->getPreco(),
                $produto->getImagem()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function excluir(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}