<?php
require_once("conexao.php");

echo "<h1 style='text-align: center; background: #4e73df; color: white; padding: 20px;'>📚 Adicionando Série e Turma aos Alunos</h1>";

try {
    // Adicionar coluna serie
    $pdo->exec("ALTER TABLE alunos ADD COLUMN serie VARCHAR(50) NULL AFTER matricula");
    echo "<p style='color: green; font-size: 18px;'>✓ Coluna 'serie' adicionada à tabela alunos!</p>";
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "<p style='color: orange;'>⚠ Coluna 'serie' já existe na tabela alunos.</p>";
    } else {
        echo "<p style='color: red;'>✗ Erro ao adicionar coluna 'serie': " . $e->getMessage() . "</p>";
    }
}

try {
    // Adicionar coluna turma
    $pdo->exec("ALTER TABLE alunos ADD COLUMN turma VARCHAR(50) NULL AFTER serie");
    echo "<p style='color: green; font-size: 18px;'>✓ Coluna 'turma' adicionada à tabela alunos!</p>";
} catch(PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "<p style='color: orange;'>⚠ Coluna 'turma' já existe na tabela alunos.</p>";
    } else {
        echo "<p style='color: red;'>✗ Erro ao adicionar coluna 'turma': " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<h2 style='color: green; text-align: center;'>✅ ATUALIZAÇÃO CONCLUÍDA!</h2>";
echo "<p style='text-align: center; font-size: 18px;'>Agora você pode cadastrar a série e turma dos alunos!</p>";
echo "<p style='text-align: center;'><a href='painel-adm/index.php?pag=alunos' style='background: #4e73df; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-size: 18px;'>IR PARA ALUNOS</a></p>";
?>
