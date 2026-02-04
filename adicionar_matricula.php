<?php
require_once("conexao.php");

echo "<h2>🔧 Adicionando Campo Matrícula</h2>";

try {
    // Adicionar coluna matricula na tabela alunos
    $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL");
    echo "<p style='color: green;'>✓ Campo 'matricula' adicionado na tabela alunos!</p>";
    
} catch (PDOException $e) {
    if(strpos($e->getMessage(), 'Duplicate column') !== false){
        echo "<p style='color: orange;'>⚠ Campo 'matricula' já existe!</p>";
    } else {
        echo "<p style='color: red;'>ERRO: " . $e->getMessage() . "</p>";
    }
}

// Gerar matrículas para alunos existentes
try {
    $query = $pdo->query("SELECT id FROM alunos WHERE matricula IS NULL OR matricula = ''");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $ano_atual = date('Y');
    
    foreach($alunos as $aluno){
        $matricula = $ano_atual . str_pad($aluno['id'], 4, '0', STR_PAD_LEFT);
        $pdo->exec("UPDATE alunos SET matricula = '$matricula' WHERE id = '".$aluno['id']."'");
    }
    
    echo "<p style='color: green;'>✓ Matrículas geradas para " . count($alunos) . " aluno(s)!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>ERRO ao gerar matrículas: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h3 style='color: green;'>✅ CONCLUÍDO!</h3>";
echo "<p><strong>Agora você pode:</strong></p>";
echo "<ol>";
echo "<li>Criar um novo aluno no painel administrativo</li>";
echo "<li>O sistema gerará a matrícula automaticamente (Ex: 20260001)</li>";
echo "<li>Fazer login com: <strong>Matrícula</strong> + <strong>Data de Nascimento (dd/mm/aaaa)</strong></li>";
echo "</ol>";
echo "<p><a href='painel-adm' style='background: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>IR PARA PAINEL ADMIN</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Adicionar Matrícula</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f4f4;
        }
        h2 { color: #333; }
        p { padding: 5px; margin: 5px 0; }
    </style>
</head>
<body>
</body>
</html>
