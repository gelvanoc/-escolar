<?php
// SCRIPT PARA ADICIONAR TABELA MATRICULAS AO BANCO

echo "<h2>Atualização do Banco de Dados - Tabela Matrículas</h2>";
echo "<p>Aguarde enquanto adicionamos a tabela de matrículas...</p>";

require_once("conexao.php");

try {
    
    // Criar tabela matriculas
    $pdo->exec("CREATE TABLE IF NOT EXISTS `matriculas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `aluno` int(11) NOT NULL,
        `turma` int(11) NOT NULL,
        `data_matricula` date DEFAULT NULL,
        `status` varchar(20) DEFAULT 'Ativo',
        `data_cadastro` datetime DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'matriculas' criada com sucesso!</p>";
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✓✓✓ ATUALIZAÇÃO CONCLUÍDA! ✓✓✓</h3>";
    echo "<p>A tabela de matrículas foi criada. Agora você pode vincular alunos às turmas.</p>";
    echo "<p><a href='painel-adm/index.php' style='background: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>IR PARA O PAINEL ADMINISTRATIVO</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ ERRO: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Atualização - Tabela Matrículas</title>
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
