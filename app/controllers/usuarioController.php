<?php

require_once __DIR__ . '/../models/usuario.php';

class UsuarioController
{
    private $usuarioModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->usuarioModel = new Usuario();
    }

    /** Página de login — redireciona se já autenticado */
    public function index()
    {
        if (isset($_SESSION['id'])) {
            header('Location: index.php?action=listar');
            exit;
        }
        include __DIR__ . '/../views/usuario/login.php';
    }

    /** Processa o formulário de login */
    public function login()
    {
        if (empty($_POST['email']) || empty($_POST['senha'])) {
            $_SESSION['erro'] = 'Preencha todos os campos.';
            header('Location: index.php');
            exit;
        }

        // Sanitiza o e-mail antes de qualquer uso
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['erro'] = 'Formato de e-mail inválido.';
            header('Location: index.php');
            exit;
        }

        $usuario = $this->usuarioModel->autenticar($email, $_POST['senha']);

        if ($usuario !== null) {
            // SEGURANÇA: regenera o ID de sessão para prevenir Session Fixation
            session_regenerate_id(true);

            $_SESSION['id']   = $usuario['id'];
            $_SESSION['nome'] = $usuario['nome'];

            header('Location: index.php?action=listar');
            exit;
        }

        $_SESSION['erro'] = 'E-mail ou senha inválidos.';
        header('Location: index.php');
        exit;
    }

    /** Encerra a sessão de forma completa e segura */
    public function logout()
    {
        // Remove o cookie de sessão do navegador do cliente
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_unset();
        session_destroy();

        header('Location: index.php');
        exit;
    }
}
