<?php
// SCRIPT DE INSTALAÇÃO AUTOMÁTICA DO BANCO DE DADOS

echo "<h2>Instalação do Sistema Portal Escolar</h2>";
echo "<p>Aguarde enquanto criamos o banco de dados...</p>";

// Configurações do banco
$servidor = 'localhost';
$usuario = 'root';
$senha = '';
$banco = 'escolar';

try {
    // Conectar SEM especificar o banco de dados
    $pdo = new PDO("mysql:host=$servidor;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color: green;'>✓ Conexão com MySQL estabelecida!</p>";
    
    // Criar o banco de dados
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$banco` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci");
    echo "<p style='color: green;'>✓ Banco de dados '$banco' criado com sucesso!</p>";
    
    // Selecionar o banco
    $pdo->exec("USE `$banco`");
    
    // Criar tabela usuarios
    $pdo->exec("CREATE TABLE IF NOT EXISTS `usuarios` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `senha` varchar(255) NOT NULL,
        `nivel` varchar(50) NOT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'usuarios' criada!</p>";
    
    // Criar tabela professores
    $pdo->exec("CREATE TABLE IF NOT EXISTS `professores` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'professores' criada!</p>";
    
    // Criar tabela alunos
    $pdo->exec("CREATE TABLE IF NOT EXISTS `alunos` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `sexo` varchar(1) DEFAULT 'M',
        `data_nascimento` date DEFAULT NULL,
        `idade` int(11) DEFAULT NULL,
        `responsavel` varchar(20) DEFAULT NULL,
        `matricula` varchar(20) DEFAULT NULL,
        `serie` varchar(50) DEFAULT NULL,
        `turma` varchar(10) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`),
        UNIQUE KEY `matricula` (`matricula`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'alunos' criada!</p>";
    
    // Criar tabela responsaveis
    $pdo->exec("CREATE TABLE IF NOT EXISTS `responsaveis` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'responsaveis' criada!</p>";
    
    // Criar tabela secretarios
    $pdo->exec("CREATE TABLE IF NOT EXISTS `secretarios` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'secretarios' criada!</p>";
    
    // Criar tabela tesoureiros
    $pdo->exec("CREATE TABLE IF NOT EXISTS `tesoureiros` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'tesoureiros' criada!</p>";
    
    // Criar tabela funcionarios
    $pdo->exec("CREATE TABLE IF NOT EXISTS `funcionarios` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `cpf` varchar(20) NOT NULL,
        `email` varchar(100) NOT NULL,
        `telefone` varchar(20) DEFAULT NULL,
        `endereco` varchar(255) DEFAULT NULL,
        `foto` varchar(255) DEFAULT 'sem-foto.jpg',
        `cargo` varchar(100) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `cpf` (`cpf`),
        UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'funcionarios' criada!</p>";
    
    // Criar tabela disciplinas
    $pdo->exec("CREATE TABLE IF NOT EXISTS `disciplinas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `descricao` text DEFAULT NULL,
        `carga_horaria` int(11) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'disciplinas' criada!</p>";
    
    // Criar tabela salas
    $pdo->exec("CREATE TABLE IF NOT EXISTS `salas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(50) NOT NULL,
        `descricao` text DEFAULT NULL,
        `capacidade` int(11) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'salas' criada!</p>";
    
    // Criar tabela turmas
    $pdo->exec("CREATE TABLE IF NOT EXISTS `turmas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `nome` varchar(100) NOT NULL,
        `sala` int(11) DEFAULT NULL,
        `professor` int(11) DEFAULT NULL,
        `disciplina` int(11) DEFAULT NULL,
        `ano` varchar(10) DEFAULT NULL,
        `turno` varchar(20) DEFAULT NULL,
        `vagas` int(11) DEFAULT NULL,
        `data_cadastro` date DEFAULT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'turmas' criada!</p>";
    
    // Criar tabela matriculas
    $pdo->exec("CREATE TABLE IF NOT EXISTS `matriculas` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `aluno` int(11) NOT NULL,
        `turma` int(11) NOT NULL,
        `data_matricula` date DEFAULT NULL,
        `status` varchar(20) DEFAULT 'Ativo',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8");
    echo "<p style='color: green;'>✓ Tabela 'matriculas' criada!</p>";
    
    // Inserir usuário administrador padrão
    $email_adm = 'hvfadvocacia@gmail.com';
    
    // Verificar se já existe admin
    $query = $pdo->query("SELECT * FROM usuarios WHERE nivel = 'Admin'");
    $res = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($res) == 0){
        $pdo->exec("INSERT INTO usuarios (nome, cpf, email, senha, nivel, data_cadastro) VALUES ('Administrador', '000.000.000-00', '$email_adm', '123', 'Admin', CURDATE())");
        echo "<p style='color: green;'>✓ Usuário administrador criado!</p>";
        echo "<p style='color: blue;'><strong>Email:</strong> $email_adm</p>";
        echo "<p style='color: blue;'><strong>Senha:</strong> 123</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Usuário administrador já existe!</p>";
    }
    
    echo "<hr>";
    echo "<h3 style='color: green;'>✓✓✓ INSTALAÇÃO CONCLUÍDA COM SUCESSO! ✓✓✓</h3>";
    echo "<p><a href='index.php' style='background: #4e73df; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>ACESSAR O SISTEMA</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>✗ ERRO: " . $e->getMessage() . "</p>";
    echo "<hr>";
    echo "<h3>Verifique:</h3>";
    echo "<ul>";
    echo "<li>O XAMPP está iniciado?</li>";
    echo "<li>O MySQL está rodando? (botão 'Start' no módulo MySQL do XAMPP)</li>";
    echo "<li>O usuário é 'root' e a senha está vazia?</li>";
    echo "</ul>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Instalação - Portal Escolar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: #f4f4f4;
        }
        h2 {
            color: #333;
        }
        p {
            padding: 5px;
            margin: 5px 0;
        }
    </style>
</head>
<body>
</body>
</html>
