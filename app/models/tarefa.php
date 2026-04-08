<?php
require_once __DIR__ . '/../config/databaseTodoList.php';

class Tarefa
{
    private $conn;

    public function __construct()
    {
        $db = new DatabaseTodoList();
        $this->conn = $db->conectar();
    }

    /** Listar todas as tarefas de um usuário ordenadas por data de criação */
    public function listarAtivas($idUsuario)
    {
        $tarefas   = [];
        $idUsuario = intval($idUsuario);

        $stmt = $this->conn->prepare(
            "SELECT * FROM tarefas WHERE id_usuario = ? ORDER BY data_criacao DESC"
        );
        if (!$stmt) return $tarefas;

        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($row = $resultado->fetch_assoc()) {
            $tarefas[] = $row;
        }

        $stmt->close();
        return $tarefas;
    }

    /** Criar uma nova tarefa */
    public function criar($descricao, $idUsuario)
    {
        $idUsuario = intval($idUsuario);

        $stmt = $this->conn->prepare(
            "INSERT INTO tarefas (descricao, id_usuario) VALUES (?, ?)"
        );
        if (!$stmt) return false;

        $stmt->bind_param("si", $descricao, $idUsuario);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    /** Excluir tarefa garantindo que pertença ao usuário (IDOR prevention) */
    public function excluir($id, $idUsuario)
    {
        $id        = intval($id);
        $idUsuario = intval($idUsuario);

        $stmt = $this->conn->prepare(
            "DELETE FROM tarefas WHERE id = ? AND id_usuario = ?"
        );
        if (!$stmt) return false;

        $stmt->bind_param("ii", $id, $idUsuario);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    /** Editar descrição de uma tarefa (com verificação de dono) */
    public function editar($id, $descricao, $idUsuario)
    {
        $id        = intval($id);
        $idUsuario = intval($idUsuario);

        $stmt = $this->conn->prepare(
            "UPDATE tarefas SET descricao = ? WHERE id = ? AND id_usuario = ?"
        );
        if (!$stmt) return false;

        $stmt->bind_param("sii", $descricao, $id, $idUsuario);
        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    /** Buscar tarefa por ID para preencher o form de edição */
    public function buscarPorId($id, $idUsuario)
    {
        $id        = intval($id);
        $idUsuario = intval($idUsuario);

        $stmt = $this->conn->prepare(
            "SELECT * FROM tarefas WHERE id = ? AND id_usuario = ? LIMIT 1"
        );
        if (!$stmt) return null;

        $stmt->bind_param("ii", $id, $idUsuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tarefa    = $resultado->fetch_assoc();
        $stmt->close();

        return $tarefa;
    }
}
