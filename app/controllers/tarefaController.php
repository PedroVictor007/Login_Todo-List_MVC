<?php

require_once __DIR__ . '/../models/tarefa.php';
require_once __DIR__ . '/../middlewares/Auth.php';

class TarefaController
{
    private $tarefaModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->tarefaModel = new Tarefa();
    }

    /** Lista as tarefas do usuário autenticado */
    public function listar()
    {
        Auth::verificar();

        $tarefas = $this->tarefaModel->listarAtivas($_SESSION['id']);
        include __DIR__ . '/../views/tarefa/listar.php';
    }

    /** Cria uma nova tarefa */
    public function criar()
    {
        Auth::verificar();

        $descricao = trim($_POST['descricao'] ?? '');

        if (!empty($descricao) && mb_strlen($descricao) <= 500) {
            $this->tarefaModel->criar($descricao, $_SESSION['id']);
        }

        header('Location: index.php?action=listar');
        exit;
    }

    /** Exclui uma tarefa (verifica propriedade no Model via id_usuario) */
    public function excluir()
    {
        Auth::verificar();

        $id = $_GET['delete'] ?? null;

        if ($id !== null && is_numeric($id)) {
            $this->tarefaModel->excluir((int)$id, $_SESSION['id']);
        }

        header('Location: index.php?action=listar');
        exit;
    }

    /** Exibe o formulário de edição de uma tarefa */
    public function editarTarefa()
    {
        Auth::verificar();

        $id = $_GET['id'] ?? null;

        if ($id !== null && is_numeric($id)) {
            $tarefa = $this->tarefaModel->buscarPorId((int)$id, $_SESSION['id']);

            if ($tarefa) {
                include __DIR__ . '/../views/tarefa/editar.php';
                return;
            }
        }

        // Tarefa não encontrada ou não pertence ao usuário
        header('Location: index.php?action=listar');
        exit;
    }

    /** Salva as alterações de uma tarefa */
    public function atualizar()
    {
        Auth::verificar();

        $id        = $_POST['id'] ?? null;
        $descricao = trim($_POST['descricao'] ?? '');

        if ($id !== null && is_numeric($id) && !empty($descricao) && mb_strlen($descricao) <= 500) {
            $this->tarefaModel->editar((int)$id, $descricao, $_SESSION['id']);
        }

        header('Location: index.php?action=listar');
        exit;
    }
}
