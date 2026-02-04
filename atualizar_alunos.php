<?php
// SCRIPT PARA ADICIONAR CAMPO DE MATRÍCULA E AJUSTAR SISTEMA

echo "<h2>Atualização do Sistema de Alunos</h2>";
echo "<p>Adicionando campo de matrícula e ajustando login...</p>";

require_once("conexao.php");

try {
    
    // Adicionar campo matricula na tabela alunos
    $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) DEFAULT NULL AFTER id");
    echo "<p style='color: green;'>✓ Campo 'matricula' adicionado na tabela alunos!</p>";
    
    // Criar índice único para matrícula
    $pdo->exec("ALTER TABLE alunos ADD UNIQUE KEY `matricula` (`matricula`)");
    echo "<p style='color: green;'>✓ Índice único criado para matrícula!</p>";
    
    // Gerar matrículas automáticas para alunos existentes
    $query = $pdo->query("SELECT id, data_cadastro FROM alunos WHERE matricula IS NULL");
    $res = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($res) > 0){
        foreach($res as $aluno){
            $ano = date('Y', strtotime($aluno['data_cadastro']));
            $numero = str_pad($aluno['id'], 4, '0', STR_PAD_LEFT);
            $matricula = $ano . $numero;
            
            $pdo->exec("UPDATE alunos SET matricula = '$matricula' WHERE id = '".$aluno['id']."'");
        }
        echo "<p style='color: green;'>✓ Matrículas geradas automaticamente para ".count($res)." aluno(s)!</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✓✓✓ ATUALIZAÇÃO CONCLUÍDA! ✓✓✓</h3>";
    echo "<h4>Sistema de Login Atualizado:</h4>";
    echo "<ul>";
    echo "<li><strong>Login:</strong> Número da Matrícula (Ex: 20260001)</li>";
    echo "<li><strong>Senha:</strong> Data de Nascimento (formato: dd/mm/aaaa)</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='background: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>VOLTAR AO SISTEMA</a></p>";
    
} catch (PDOException $e) {
    // Se o campo já existe, só informar
    if(strpos($e->getMessage(), 'Duplicate column name') !== false){
        echo "<p style='color: orange;'>⚠ Campo 'matricula' já existe na tabela!</p>";
        echo "<p style='color: green;'>✓ Sistema já está atualizado!</p>";
    } else {
        echo "<p style='color: red;'>✗ ERRO: " . $e->getMessage() . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Atualização - Sistema de Alunos</title>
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
