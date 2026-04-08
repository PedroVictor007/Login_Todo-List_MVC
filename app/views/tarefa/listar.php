<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nomeUsuario = $_SESSION['nome'] ?? 'Usuário';

// Prevenção extra para o foreach
$tarefas = $tarefas ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Tarefas — TaskFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-start:    #0d0d1a;
            --bg-mid:      #1a1040;
            --bg-end:      #0d1a2e;
            --glass-bg:    rgba(255, 255, 255, 0.05);
            --glass-border:rgba(255, 255, 255, 0.10);
            --primary:     #6366f1;
            --primary-h:   #4f46e5;
            --text:        #f1f5f9;
            --text-muted:  #94a3b8;
            --danger:      #ef4444;
            --danger-h:    #dc2626;
            --warning:     #eab308;
            --warning-h:   #ca8a04;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--bg-start) 0%, var(--bg-mid) 50%, var(--bg-end) 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-attachment: fixed;
        }

        /* Navbar */
        .navbar {
            background: rgba(13, 13, 26, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand-name {
            font-size: 1.4rem;
            font-weight: 700;
            background: linear-gradient(90deg, #e0e7ff, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-name {
            font-weight: 500;
            color: var(--text-muted);
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 0.5rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            background: var(--danger);
            color: white;
        }

        /* Container Principal */
        .container {
            max-width: 800px;
            margin: 3rem auto;
            padding: 0 1rem;
            width: 100%;
            flex-grow: 1;
        }

        /* Card Formulário */
        .card-add {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 3rem;
            backdrop-filter: blur(16px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .form-add {
            display: flex;
            gap: 1rem;
        }

        .form-add input {
            flex-grow: 1;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--glass-border);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: var(--text);
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.2s, background 0.2s;
        }
        .form-add input:focus {
            outline: none;
            border-color: var(--primary);
            background: rgba(99,102,241,0.08);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border: none;
            color: white;
            padding: 0 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-family: inherit;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 4px 15px rgba(99,102,241,0.4);
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(99,102,241,0.5);
        }

        /* Lista de Tarefas */
        .task-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .task-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid var(--glass-border);
            padding: 1.2rem 1.5rem;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s, background 0.2s;
            animation: slideIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .task-item:last-child { margin-bottom: 2rem; }
        .task-item:hover {
            background: rgba(255,255,255,0.06);
            transform: translateY(-2px);
        }

        .task-desc {
            font-size: 1.05rem;
            line-height: 1.4;
            max-width: 70%;
            word-wrap: break-word;
        }

        .task-actions {
            display: flex;
            gap: 0.8rem;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-edit {
            background: rgba(234, 179, 8, 0.15);
            color: #fde047;
            border: 1px solid rgba(234, 179, 8, 0.3);
        }
        .btn-edit:hover { background: var(--warning); color: #fff; }

        .btn-delete {
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .btn-delete:hover { background: var(--danger); color: #fff; }

        .empty-state {
            text-align: center;
            padding: 4rem 0;
            color: var(--text-muted);
            background: var(--glass-bg);
            border: 1px dashed var(--glass-border);
            border-radius: 16px;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 600px) {
            .form-add { flex-direction: column; }
            .btn-add { padding: 1rem; }
            .task-item { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .task-desc { max-width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="brand">
            <span class="brand-name">TaskFlow</span>
        </div>
        <div class="user-info">
            <span class="user-name">Olá, <?= htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8') ?></span>
            <a href="index.php?action=logout" class="btn-logout">Sair</a>
        </div>
    </nav>

    <main class="container">
        
        <div class="card-add">
            <form action="index.php?action=criar" method="POST" class="form-add">
                <input type="text" name="descricao" placeholder="O que você precisa fazer?" required autocomplete="off" maxlength="500">
                <button type="submit" class="btn-add">Adicionar</button>
            </form>
        </div>

        <?php if (!empty($tarefas)): ?>
            <ul class="task-list">
                <?php foreach ($tarefas as $index => $tarefa): ?>
                    <li class="task-item" style="animation-delay: <?= $index * 0.05 ?>s">
                        <span class="task-desc"><?= nl2br(htmlspecialchars($tarefa['descricao'], ENT_QUOTES, 'UTF-8')) ?></span>
                        <div class="task-actions">
                            <a href="index.php?action=editar&id=<?= $tarefa['id'] ?>" class="btn-action btn-edit">Editar</a>
                            <a href="index.php?action=excluir&delete=<?= $tarefa['id'] ?>" class="btn-action btn-delete" onclick="return confirm('Tem certeza que deseja excluir?');">Excluir</a>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <div class="empty-state">
                <div style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;">📝</div>
                <h3>Tudo limpo por aqui!</h3>
                <p>Nenhuma tarefa adicionada no momento.</p>
            </div>
        <?php endif; ?>

    </main>

</body>
</html>