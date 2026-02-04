<?php
require_once("conexao.php");

echo "<h1 style='text-align: center; color: white; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 10px;'>🎓 CONFIGURAÇÃO COMPLETA DO SISTEMA</h1>";

// ===============================================
// PASSO 1: ADICIONAR COLUNA MATRICULA
// ===============================================
echo "<div style='background: #d1ecf1; padding: 20px; margin: 20px 0; border-left: 5px solid #0c5460; border-radius: 5px;'>";
echo "<h2>📋 Passo 1: Configurando tabela de alunos</h2>";

try {
    $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL");
    echo "<p style='color: green; font-weight: bold;'>✅ Coluna 'matricula' adicionada!</p>";
} catch(Exception $e) {
    if(strpos($e->getMessage(), 'Duplicate') !== false){
        echo "<p style='color: blue;'>ℹ️ Coluna 'matricula' já existe!</p>";
    } else {
        echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
    }
}

echo "</div>";

// ===============================================
// PASSO 2: CRIAR USUÁRIO ADMINISTRADOR
// ===============================================
echo "<div style='background: #d4edda; padding: 20px; margin: 20px 0; border-left: 5px solid #28a745; border-radius: 5px;'>";
echo "<h2>👨‍💼 Passo 2: Criando usuário ADMINISTRADOR</h2>";

try {
    // Verificar se admin já existe
    $check = $pdo->query("SELECT * FROM usuarios WHERE email = 'admin@admin.com'");
    
    if($check->rowCount() > 0){
        // Atualizar admin existente
        $pdo->exec("UPDATE usuarios SET senha = 'admin', nivel = 'Admin' WHERE email = 'admin@admin.com'");
        echo "<p style='color: blue;'>✅ Usuário admin ATUALIZADO!</p>";
    } else {
        // Criar novo admin
        $pdo->exec("INSERT INTO usuarios (nome, email, cpf, senha, nivel) VALUES ('Administrador', 'admin@admin.com', '00000000000', 'admin', 'Admin')");
        echo "<p style='color: green; font-weight: bold;'>✅ Usuário admin CRIADO com sucesso!</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

echo "</div>";

// ===============================================
// PASSO 3: CRIAR ALUNO DE TESTE
// ===============================================
echo "<div style='background: #fff3cd; padding: 20px; margin: 20px 0; border-left: 5px solid #ffc107; border-radius: 5px;'>";
echo "<h2>👨‍🎓 Passo 3: Criando ALUNO de teste</h2>";

$cpf_aluno = '12345678900';
$data_nascimento = '2005-03-15'; // 15/03/2005
$senha_aluno = '15/03/2005';

try {
    // Verificar se aluno já existe
    $check_aluno = $pdo->query("SELECT * FROM alunos WHERE cpf = '$cpf_aluno'");
    
    if($check_aluno->rowCount() > 0){
        echo "<p style='color: blue;'>ℹ️ Aluno de teste já existe!</p>";
        
        // Pegar ID e atualizar matrícula
        $aluno_existente = $check_aluno->fetch(PDO::FETCH_ASSOC);
        $id_aluno = $aluno_existente['id'];
        $matricula = '2026' . str_pad($id_aluno, 4, '0', STR_PAD_LEFT);
        
        $pdo->exec("UPDATE alunos SET matricula = '$matricula' WHERE id = $id_aluno");
        echo "<p style='color: green;'>✅ Matrícula atualizada para: <strong>$matricula</strong></p>";
        
    } else {
        // Criar aluno
        $pdo->exec("INSERT INTO alunos (nome, email, cpf, telefone, endereco, data_nascimento, sexo, foto, data_cadastro) 
                    VALUES ('João da Silva', 'joao.silva@email.com', '$cpf_aluno', '(11) 98765-4321', 'Rua das Flores, 123', '$data_nascimento', 'M', 'sem-foto.jpg', CURDATE())");
        
        // Pegar o ID gerado
        $id_aluno = $pdo->lastInsertId();
        $matricula = '2026' . str_pad($id_aluno, 4, '0', STR_PAD_LEFT);
        
        // Atualizar matrícula
        $pdo->exec("UPDATE alunos SET matricula = '$matricula' WHERE id = $id_aluno");
        
        echo "<p style='color: green; font-weight: bold;'>✅ Aluno criado com sucesso!</p>";
        echo "<p>Nome: <strong>João da Silva</strong></p>";
        echo "<p>Matrícula gerada: <strong>$matricula</strong></p>";
    }
    
    // Criar/atualizar usuário do aluno
    $check_user = $pdo->query("SELECT * FROM usuarios WHERE cpf = '$cpf_aluno'");
    
    if($check_user->rowCount() > 0){
        $pdo->exec("UPDATE usuarios SET senha = '$senha_aluno', nivel = 'aluno' WHERE cpf = '$cpf_aluno'");
        echo "<p style='color: blue;'>✅ Usuário do aluno atualizado!</p>";
    } else {
        $pdo->exec("INSERT INTO usuarios (nome, email, cpf, senha, nivel) VALUES ('João da Silva', 'joao.silva@email.com', '$cpf_aluno', '$senha_aluno', 'aluno')");
        echo "<p style='color: green;'>✅ Usuário do aluno criado!</p>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

echo "</div>";

// ===============================================
// PASSO 4: BUSCAR MATRÍCULA GERADA
// ===============================================
$query_matricula = $pdo->query("SELECT matricula FROM alunos WHERE cpf = '$cpf_aluno'");
$result_mat = $query_matricula->fetch(PDO::FETCH_ASSOC);
$matricula_final = $result_mat['matricula'];

// ===============================================
// EXIBIR CREDENCIAIS
// ===============================================
echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 40px; margin: 30px 0; border-radius: 10px; color: white;'>";
echo "<h1 style='text-align: center; margin-bottom: 30px;'>🔐 CREDENCIAIS DO SISTEMA</h1>";

// ADMINISTRADOR
echo "<div style='background: white; color: #333; padding: 25px; border-radius: 10px; margin: 20px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>";
echo "<h2 style='color: #4e73df; text-align: center; margin-bottom: 20px;'>👨‍💼 ADMINISTRADOR</h2>";
echo "<p style='font-size: 18px; margin: 15px 0;'><strong>URL:</strong> <a href='index.php' style='color: #007bff;'>http://localhost/portal-escolar/</a></p>";
echo "<p style='font-size: 20px; margin: 15px 0;'><strong>Email:</strong> <span style='background: #4e73df; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;'>admin@admin.com</span></p>";
echo "<p style='font-size: 20px; margin: 15px 0;'><strong>Senha:</strong> <span style='background: #1cc88a; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;'>admin</span></p>";
echo "<p style='text-align: center; margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 5px;'><strong>➡️ Acessa:</strong> PAINEL ADMINISTRATIVO (painel-adm)</p>";
echo "</div>";

// ALUNO
echo "<div style='background: white; color: #333; padding: 25px; border-radius: 10px; margin: 20px 0; box-shadow: 0 4px 6px rgba(0,0,0,0.1);'>";
echo "<h2 style='color: #f6c23e; text-align: center; margin-bottom: 20px;'>👨‍🎓 ALUNO</h2>";
echo "<p style='font-size: 18px; margin: 15px 0;'><strong>Nome:</strong> João da Silva</p>";
echo "<p style='font-size: 18px; margin: 15px 0;'><strong>URL:</strong> <a href='index.php' style='color: #007bff;'>http://localhost/portal-escolar/</a></p>";
echo "<p style='font-size: 20px; margin: 15px 0;'><strong>Login (Matrícula):</strong> <span style='background: #f6c23e; color: #333; padding: 10px 20px; border-radius: 5px; font-weight: bold;'>$matricula_final</span></p>";
echo "<p style='font-size: 20px; margin: 15px 0;'><strong>Senha:</strong> <span style='background: #36b9cc; color: white; padding: 10px 20px; border-radius: 5px; font-weight: bold;'>15/03/2005</span></p>";
echo "<p style='text-align: center; margin-top: 20px; padding: 15px; background: #fff3cd; border-radius: 5px;'><strong>➡️ Acessa:</strong> PAINEL DO ALUNO (painel-aluno)</p>";
echo "</div>";

echo "</div>";

// ===============================================
// INSTRUÇÕES
// ===============================================
echo "<div style='background: #f8f9fc; padding: 25px; border: 2px solid #4e73df; border-radius: 10px; margin: 20px 0;'>";
echo "<h2 style='color: #4e73df;'>📝 COMO USAR:</h2>";
echo "<ol style='font-size: 16px; line-height: 2;'>";
echo "<li>Acesse: <strong>http://localhost/portal-escolar/</strong></li>";
echo "<li><strong>Para Admin:</strong> Digite <code>admin@admin.com</code> e senha <code>admin</code> → vai para painel-adm</li>";
echo "<li><strong>Para Aluno:</strong> Digite a <code>matrícula ($matricula_final)</code> e senha <code>15/03/2005</code> → vai para painel-aluno</li>";
echo "<li>O sistema detecta automaticamente o tipo de usuário e redireciona para o painel correto!</li>";
echo "</ol>";
echo "</div>";

echo "<div style='text-align: center; margin: 40px 0;'>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 20px 50px; text-decoration: none; border-radius: 10px; font-size: 22px; font-weight: bold; display: inline-block; box-shadow: 0 4px 6px rgba(0,0,0,0.2);'>🚀 IR PARA O LOGIN</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema Configurado</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f8f9fc;
        }
        code {
            background: #e9ecef;
            padding: 3px 8px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
</body>
</html>
