<?php
// migrate_passwords.php
// ATENÇÃO: Rode este script por linha de comando ou via navegador para aplicar hash nas senhas.
// DEPOIS DE CONCLUÍDO, DELETE ESTE ARQUIVO!

require_once __DIR__ . '/app/config/databaseLogin.php';

try {
    $db = new DatabaseLogin();
    $conn = $db->conectar();
    
    echo "<h1>Migração de Senhas para Hashes Seguras</h1>";
    echo "<p>Iniciando o processo...</p>";

    $sql = "SELECT id, senha FROM usuarios";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $migrados = 0;
        $ignorados = 0;

        while ($usuario = $result->fetch_assoc()) {
            $senhaAtual = $usuario['senha'];
            $id = $usuario['id'];

            // Se a senha já começar com $2y$ (Bcrypt), pulamos
            if (strpos($senhaAtual, '$2y$') === 0 && strlen($senhaAtual) === 60) {
                $ignorados++;
                continue;
            }

            // Converter a senha em texto puro para hash
            $hashSeguro = password_hash($senhaAtual, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("UPDATE usuarios SET senha = ? WHERE id = ?");
            if ($stmt) {
                $stmt->bind_param("si", $hashSeguro, $id);
                if ($stmt->execute()) {
                    $migrados++;
                } else {
                    echo "<p style='color:red;'>Erro ao atualizar ID {$id}</p>";
                }
                $stmt->close();
            }
        }
        
        echo "<p style='color:green;'>Migração concluída!</p>";
        echo "<ul>";
        echo "<li>Senhas migradas: <strong>{$migrados}</strong></li>";
        echo "<li>Senhas já hasheadas (ignoradas): <strong>{$ignorados}</strong></li>";
        echo "</ul>";
        
        echo "<p><strong>MUITO IMPORTANTE: Retire ou remova o script <code>migrate_passwords.php</code> de seu servidor para evitar problemas!</strong></p>";

    } else {
        echo "<p>Nenhum usuário encontrado na base de dados.</p>";
    }
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
