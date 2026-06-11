<?php
// models/ContatoDAO.php
require_once __DIR__ . '/contato.php';

class ContatoDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        try {
            $stmt = $this->pdo->query("SELECT id, nome, email, telefone FROM contatos ORDER BY nome");
            $linhas = $stmt->fetchAll();

            $lista = [];
            foreach ($linhas as $linha) {
                $lista[] = new Contato($linha['nome'], $linha['email'], $linha['telefone'], (int)$linha['id']);
            }
            return $lista;
        } catch (PDOException $e) {
            return [];
        }
    }

    public function inserir(Contato $contato): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)");
            return $stmt->execute([
                $contato->getNome(),
                $contato->getEmail(),
                $contato->getTelefone()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // NOVA FUNÇÃO: Executa a exclusão de contatos no banco
    public function excluir(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM contatos WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}