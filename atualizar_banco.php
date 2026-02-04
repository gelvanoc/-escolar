<?php
// SCRIPT PARA ADICIONAR NOVAS TABELAS AO BANCO

echo "<h2>Atualização do Banco de Dados - Painel do Aluno</h2>";
echo "<p>Aguarde enquanto adicionamos as novas tabelas...</p>";

require_once("conexao.php");

try {
    
    // Criar tabela notas (boletim)
    $pdo->exec("CREATE TABLE IF NOT EXISTS `notas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `aluno` int(11) NOT NULL,
        `disciplina` int(11) NOT NULL,
        `turma` int(11) NOT NULL,
        `nota1` decimal(5,2) DEFAULT NULL,
        `nota2` decimal(5,2) DEFAULT NULL,
        `nota3` decimal(5,2) DEFAULT NULL,
        `nota4` decimal(5,2) DEFAULT NULL,
        `media` decimal(5,2) DEFAULT NULL,
        `faltas` int(11) DEFAULT 0,
        `situacao` varchar(20) DEFAULT 'Cursando',
        `periodo` varchar(10) DEFAULT NULL,
        `ano` varchar(10) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'notas' criada!</p>";
    
    // Criar tabela noticias
    $pdo->exec("CREATE TABLE IF NOT EXISTS `noticias` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `titulo` varchar(200) NOT NULL,
        `descricao` text NOT NULL,
        `imagem` varchar(255) DEFAULT 'sem-foto.jpg',
        `autor` int(11) DEFAULT NULL,
        `categoria` varchar(50) DEFAULT 'Geral',
        `data_cadastro` datetime DEFAULT NULL,
        `ativo` varchar(5) DEFAULT 'Sim',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'noticias' criada!</p>";
    
    // Criar tabela ocorrencias
    $pdo->exec("CREATE TABLE IF NOT EXISTS `ocorrencias` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `aluno` int(11) NOT NULL,
        `titulo` varchar(200) NOT NULL,
        `descricao` text NOT NULL,
        `tipo` varchar(50) DEFAULT 'Indisciplina',
        `gravidade` varchar(20) DEFAULT 'Leve',
        `funcionario` int(11) DEFAULT NULL,
        `data_ocorrencia` date DEFAULT NULL,
        `data_cadastro` datetime DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'ocorrencias' criada!</p>";
    
    // Criar tabela frequencia
    $pdo->exec("CREATE TABLE IF NOT EXISTS `frequencia` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `aluno` int(11) NOT NULL,
        `turma` int(11) NOT NULL,
        `disciplina` int(11) NOT NULL,
        `data_aula` date NOT NULL,
        `presente` varchar(5) DEFAULT 'Sim',
        `justificativa` text DEFAULT NULL,
        `data_cadastro` datetime DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'frequencia' criada!</p>";
    
    // Inserir algumas notícias de exemplo
    $query = $pdo->query("SELECT COUNT(*) as total FROM noticias");
    $res = $query->fetch(PDO::FETCH_ASSOC);
    
    if($res['total'] == 0){
        $pdo->exec("INSERT INTO noticias (titulo, descricao, categoria, data_cadastro, ativo) VALUES 
        ('Bem-vindo ao Portal Escolar!', 'Estamos felizes em ter você conosco. Acesse o portal regularmente para acompanhar suas notas, ocorrências e novidades da escola.', 'Geral', NOW(), 'Sim'),
        ('Calendário Escolar 2026', 'Confira o calendário escolar deste ano. As aulas iniciam em fevereiro e as férias de julho serão de 15 a 31.', 'Eventos', NOW(), 'Sim'),
        ('Horário de Atendimento', 'A secretaria está disponível de segunda a sexta, das 8h às 18h para atendimento aos alunos e responsáveis.', 'Avisos', NOW(), 'Sim')");
        echo "<p style='color: green;'>✓ Notícias de exemplo inseridas!</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✓✓✓ ATUALIZAÇÃO CONCLUÍDA! ✓✓✓</h3>";
    echo "<p><a href='index.php' style='background: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>VOLTAR AO SISTEMA</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ ERRO: " . $e->getMessage() . "</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Atualização do Banco - Portal Escolar</title>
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
