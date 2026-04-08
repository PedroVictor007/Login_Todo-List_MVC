<?php

/**
 * Middleware de Autenticação
 * Centraliza a verificação de sessão para proteger rotas.
 */
class Auth
{
    public static function verificar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['id'])) {
            $_SESSION['erro'] = 'Você precisa fazer login para acessar esta página.';
            header('Location: index.php');
            exit;
        }
    }
}
