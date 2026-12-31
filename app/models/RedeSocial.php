<?php

declare(strict_types=1);

namespace app\models;

use app\config\Conexao;
use PDO;

class RedeSocial
{
    private ?int $id;
    private ?int $perfil_id;
    private string $nome_socialmidia;
    private string $link_pagina;
    private string $icone;

    public function __construct(
        string $nome_socialmidia,
        string $link_pagina,
        string $icone,
        ?int $perfil_id = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->perfil_id = $perfil_id;
        $this->nome_socialmidia = $nome_socialmidia;
        $this->link_pagina = $link_pagina;
        $this->icone = $icone;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPerfilId(): ?int
    {
        return $this->perfil_id;
    }

    public function getNomeRedeSocial(): string
    {
        return $this->nome_socialmidia;
    }

    public function getUrl(): string
    {
        return $this->link_pagina;
    }

    public function getIconeRedeSocial(): string
    {
        return $this->icone;
    }

    public function salvar(): bool
    {
        $pdo = Conexao::getInstancia();

        if ($this->id !== null) {
            $sql = "UPDATE redes_sociais
                    SET perfil_id = :perfil_id,
                        nome_socialmidia = :nome_socialmidia,
                        link_pagina = :link_pagina,
                        icone = :icone
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);

            return $stmt->execute([
                ':perfil_id' => $this->perfil_id,
                ':nome_socialmidia' => $this->nome_socialmidia,
                ':link_pagina' => $this->link_pagina,
                ':icone' => $this->icone,
                ':id' => $this->id,
            ]);
        }

        $sql = "INSERT INTO redes_sociais (perfil_id, nome_socialmidia, link_pagina, icone)
                VALUES (:perfil_id, :nome_socialmidia, :link_pagina, :icone)";
        $stmt = $pdo->prepare($sql);
        $ok = $stmt->execute([
            ':perfil_id' => $this->perfil_id,
            ':nome_socialmidia' => $this->nome_socialmidia,
            ':link_pagina' => $this->link_pagina,
            ':icone' => $this->icone,
        ]);

        if ($ok) {
            $this->id = (int) $pdo->lastInsertId();
        }

        return $ok;
    }

    public static function buscarPorId(int $id): ?self
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare("SELECT * FROM redes_sociais WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$dados) {
            return null;
        }

        return new self(
            (string) ($dados['nome_socialmidia'] ?? ''),
            (string) ($dados['link_pagina'] ?? ''),
            (string) ($dados['icone'] ?? ''),
            isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
            isset($dados['id']) ? (int) $dados['id'] : null
        );
    }

    /** @return self[] */
    public static function listarTodos(): array
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->query("SELECT * FROM redes_sociais ORDER BY id ASC");
        $linhas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $redes = [];
        foreach ($linhas as $dados) {
            $redes[] = new self(
                (string) ($dados['nome_socialmidia']  ?? ''),
                (string) ($dados['link_pagina'] ?? ''),
                (string) ($dados['icone']  ?? ''),
                isset($dados['perfil_id']) ? (int) $dados['perfil_id'] : null,
                isset($dados['id']) ? (int) $dados['id'] : null
            );
        }

        return $redes;
    }
   public static function excluir(int $id): bool
    {
        $pdo = Conexao::getInstancia();

        $stmt = $pdo->prepare('DELETE FROM redes_sociais WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
 
}
