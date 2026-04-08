<?php
require_once __DIR__ . '/../config/databaseLogin.php';

class Usuario
{
    private $conn;

    public function __construct()
    {
        $db = new DatabaseLogin();
        $this->conn = $db->conectar();
    }

    /**
     * Autentica o usuário buscando pelo e-mail e verificando
     * a senha com password_verify() (bcrypt). Usa Prepared Statement
     * para eliminar qualquer risco de SQL Injection.
     */
    public function autenticar($email, $senha)
    {
        $stmt = $this->conn->prepare("SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario   = $resultado->fetch_assoc();
        $stmt->close();

        // Verifica a senha usando hash bcrypt (nunca compara em plain text)
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            // Atualiza o hash automaticamente se o custo/algoritmo mudou
            if (password_needs_rehash($usuario['senha'], PASSWORD_BCRYPT)) {
                $novoHash = password_hash($senha, PASSWORD_BCRYPT);
                $this->atualizarSenha($usuario['id'], $novoHash);
            }
            return $usuario;
        }

        return null;
    }

    /**
     * Atualiza o hash da senha de um usuário (usado para rehash automático).
     */
    private function atualizarSenha($id, $novoHash)
    {
        $stmt = $this->conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("si", $novoHash, $id);
            $stmt->execute();
            $stmt->close();
        }
    }
}