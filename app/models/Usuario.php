<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class Usuario
{
    public function __construct(
        private ?int $id,
        private string $nome_usuario,
        private string $email,
        private string $senha_hash = ''
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomeUsuario(): string
    {
        return $this->nome_usuario;
    }

    public function getEmailUser(): string
    {
        return $this->email;
    }

    public function getSenha(): string
    {
        return $this->senha_hash;
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();
        $stmt = $pdo->query(
            'SELECT id, nome_usuario, email FROM usuarios ORDER BY id DESC'
        );

        $usuarios = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $usuarios[] = new self(
                id: isset($linha['id']) ? (int) $linha['id'] : null,
                nome_usuario: (string) ($linha['nome_usuario'] ?? ''),
                email: (string) ($linha['email'] ?? '')
            );
        }

        return $usuarios;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare(
            'SELECT id, nome_usuario, email FROM usuarios WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$linha) {
            return null;
        }

        return new self(
            id: isset($linha['id']) ? (int) $linha['id'] : null,
            nome_usuario: (string) ($linha['nome_usuario'] ?? ''),
            email: (string) ($linha['email'] ?? '')
        );
    }

    public function salvar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            if ($this->senha_hash !== '') {
                $sql = 'UPDATE usuarios
                        SET nome_usuario = :nome_usuario,
                            email = :email,
                            senha_hash = :senha_hash
                        WHERE id = :id';
                $stmt = $pdo->prepare($sql);

                return $stmt->execute([
                    ':nome_usuario' => $this->nome_usuario,
                    ':email' => $this->email,
                    ':senha_hash' => $this->senha_hash,
                    ':id' => $this->id,
                ]);
            }

            $sql = 'UPDATE usuarios
                    SET nome_usuario = :nome_usuario,
                        email = :email
                    WHERE id = :id';
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':nome_usuario' => $this->nome_usuario,
                ':email' => $this->email,
                ':id' => $this->id,
            ]);
        }

        $sql = 'INSERT INTO usuarios (nome_usuario, email, senha_hash)
                VALUES (:nome_usuario, :email, :senha_hash)';
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':nome_usuario' => $this->nome_usuario,
            ':email' => $this->email,
            ':senha_hash' => $this->senha_hash,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function excluirPorId(int $id): bool
    {
        $pdo = Conexao::getInstancia();
        $stmt = $pdo->prepare('DELETE FROM usuarios WHERE id = :id');

        return $stmt->execute([':id' => $id]);
    }
}