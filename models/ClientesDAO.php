<?php
// models/ClientesDAO.php
require_once __DIR__ . '/Clientes.php'; // CORRIGIDO: Agora aponta para o plural correto!

class ClientesDAO {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos(): array {
        try {
            $stmt = $this->pdo->query("SELECT id, nome, email, telefone FROM clientes ORDER BY nome");
            $linhas = $stmt->fetchAll();

            $lista = [];
            foreach ($linhas as $linha) {
                $lista[] = new Cliente($linha['nome'], $linha['email'], $linha['telefone'], (int)$linha['id']);
            }
            return $lista;
        } catch (PDOException $e) {
            return [];
        }
    }

    public function inserir(Cliente $cliente): bool {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO clientes (nome, email, telefone) VALUES (?, ?, ?)");
            return $stmt->execute([
                $cliente->getNome(),
                $cliente->getEmail(),
                $cliente->getTelefone()
            ]);
        } catch (PDOException $e) {
            return false;
        }
    }

    // NOVA FUNÇÃO: Executa a exclusão de clientes no banco
    public function excluir(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM clientes WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}