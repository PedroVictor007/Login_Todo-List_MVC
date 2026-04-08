<?php
$erro = '';
if (isset($_SESSION['erro'])) {
    $erro = htmlspecialchars($_SESSION['erro'], ENT_QUOTES, 'UTF-8');
    unset($_SESSION['erro']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acesse sua conta para gerenciar suas tarefas.">
    <title>Login — TaskFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg-start:    #0d0d1a;
            --bg-mid:      #1a1040;
            --bg-end:      #0d1a2e;
            --glass-bg:    rgba(255, 255, 255, 0.045);
            --glass-border:rgba(255, 255, 255, 0.10);
            --primary:     #6366f1;
            --primary-h:   #4f46e5;
            --accent:      #8b5cf6;
            --text:        #f1f5f9;
            --text-muted:  #94a3b8;
            --error-bg:    rgba(239, 68, 68, 0.15);
            --error-border:rgba(239, 68, 68, 0.40);
            --error-text:  #fca5a5;
            --radius:      16px;
            --shadow:      0 25px 50px rgba(0,0,0,0.5);
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-mid) 50%, var(--bg-end) 100%);
            color: var(--text);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
        }

        /* Orbs animados no fundo */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
            animation: drift 12s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 0;
        }
        .orb-1 { width: 500px; height: 500px; background: #6366f1; top: -150px; left: -150px; animation-duration: 14s; }
        .orb-2 { width: 400px; height: 400px; background: #8b5cf6; bottom: -100px; right: -100px; animation-duration: 10s; animation-delay: -4s; }
        .orb-3 { width: 300px; height: 300px; background: #06b6d4; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-duration: 16s; animation-delay: -8s; }

        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(30px, 40px) scale(1.08); }
        }

        .wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-radius: var(--radius);
            padding: 2.8rem 2.4rem 2.4rem;
            box-shadow: var(--shadow);
            animation: fadeUp 0.6s cubic-bezier(.22,1,.36,1) both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(32px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            display: flex;
            align-items: center;
            gap: .65rem;
            margin-bottom: 2rem;
        }

        .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
            box-shadow: 0 4px 20px rgba(99,102,241,0.45);
        }

        .brand-name {
            font-size: 1.45rem;
            font-weight: 700;
            background: linear-gradient(90deg, #e0e7ff, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        h1 {
            font-size: 1.15rem;
            font-weight: 500;
            color: var(--text-muted);
            margin-bottom: 1.8rem;
            letter-spacing: .01em;
        }

        /* Alerta de erro */
        .alert-error {
            display: flex;
            align-items: center;
            gap: .6rem;
            background: var(--error-bg);
            border: 1px solid var(--error-border);
            border-radius: 10px;
            padding: .75rem 1rem;
            margin-bottom: 1.4rem;
            color: var(--error-text);
            font-size: .875rem;
            animation: shake .4s cubic-bezier(.36,.07,.19,.97) both;
        }
        @keyframes shake {
            10%, 90%  { transform: translateX(-2px); }
            20%, 80%  { transform: translateX(4px); }
            30%, 50%, 70% { transform: translateX(-6px); }
            40%, 60%  { transform: translateX(6px); }
        }

        label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: .45rem;
        }

        .field { margin-bottom: 1.3rem; }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: .85rem 1.1rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--glass-border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'Poppins', sans-serif;
            font-size: .95rem;
            outline: none;
            transition: border-color .25s, box-shadow .25s, background .25s;
        }

        input[type="email"]::placeholder,
        input[type="password"]::placeholder {
            color: rgba(148,163,184,0.5);
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--primary);
            background: rgba(99,102,241,0.08);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }

        .btn-primary {
            width: 100%;
            padding: .9rem;
            margin-top: .5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border: none;
            border-radius: 10px;
            color: #fff;
            font-family: 'Poppins', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            letter-spacing: .03em;
            transition: transform .2s, box-shadow .2s, filter .2s;
            box-shadow: 0 4px 20px rgba(99,102,241,0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(99,102,241,0.55);
            filter: brightness(1.08);
        }

        .btn-primary:active { transform: translateY(0); }

        .footer-note {
            text-align: center;
            margin-top: 1.6rem;
            font-size: .78rem;
            color: rgba(148,163,184,0.55);
        }
    </style>
</head>
<body>

    <!-- Orbs de fundo -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="wrapper">
        <div class="card">

            <div class="brand">
                <div class="brand-icon">✦</div>
                <span class="brand-name">TaskFlow</span>
            </div>

            <h1>Entre na sua conta</h1>

            <?php if ($erro !== ''): ?>
                <div class="alert-error" role="alert" id="msg-erro">
                    <span>⚠</span>
                    <span><?= $erro ?></span>
                </div>
            <?php endif; ?>

            <form action="index.php?action=login" method="POST" id="form-login" novalidate>

                <div class="field">
                    <label for="email">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="seu@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="field">
                    <label for="senha">Senha</label>
                    <input
                        type="password"
                        id="senha"
                        name="senha"
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="btn-primary" id="btn-entrar">
                    Entrar
                </button>

            </form>

            <p class="footer-note">TaskFlow &copy; <?= date('Y') ?> — Suas tarefas, organizadas.</p>
        </div>
    </div>

</body>
</html>