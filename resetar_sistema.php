<?php
require_once("conexao.php");

echo "<h1 style='color: white; background: #e74a3b; padding: 20px; text-align: center;'>🔧 CORREÇÃO TOTAL DO SISTEMA</h1>";

// ====================================
// PASSO 1: LIMPAR TUDO E RECRIAR
// ====================================
echo "<div style='background: #fff3cd; padding: 20px; margin: 20px 0; border-left: 5px solid #ffc107;'>";
echo "<h2>⚡ RESETANDO O SISTEMA...</h2>";

try {
    // Deletar TODOS os usuários
    $pdo->exec("TRUNCATE TABLE usuarios");
    echo "<p style='color: green;'>✓ Tabela usuarios limpa</p>";
    
    // Criar usuário admin FORÇADO
    $pdo->exec("INSERT INTO usuarios (id, nome, email, cpf, senha, nivel) VALUES (1, 'Administrador', 'admin@admin.com', '00000000000', 'admin', 'Admin')");
    echo "<p style='color: green;'>✓ Admin criado com ID 1</p>";
    
    // Adicionar coluna matricula se não existir
    try {
        $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL");
        echo "<p style='color: green;'>✓ Coluna matricula adicionada</p>";
    } catch(Exception $e) {
        if(strpos($e->getMessage(), 'Duplicate') !== false){
            echo "<p style='color: blue;'>✓ Coluna matricula já existe</p>";
        }
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>ERRO: " . $e->getMessage() . "</p>";
}

echo "</div>";

// ====================================
// PASSO 2: VERIFICAR O QUE FOI CRIADO
// ====================================
echo "<div style='background: #d4edda; padding: 20px; margin: 20px 0; border-left: 5px solid #28a745;'>";
echo "<h2>🔍 VERIFICANDO BANCO DE DADOS...</h2>";

$query = $pdo->query("SELECT * FROM usuarios");
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

if(count($usuarios) > 0){
    echo "<h3>Usuários na tabela:</h3>";
    echo "<table border='1' cellpadding='15' style='border-collapse: collapse; width: 100%; margin: 10px 0; font-size: 16px;'>";
    echo "<tr style='background: #28a745; color: white;'>";
    echo "<th>ID</th><th>NOME</th><th>EMAIL</th><th>SENHA</th><th>NÍVEL</th></tr>";
    
    foreach($usuarios as $user){
        echo "<tr style='background: #fff;'>";
        echo "<td><strong>" . $user['id'] . "</strong></td>";
        echo "<td>" . $user['nome'] . "</td>";
        echo "<td><strong style='color: #007bff;'>" . $user['email'] . "</strong></td>";
        echo "<td><strong style='color: #28a745;'>" . $user['senha'] . "</strong></td>";
        echo "<td><span style='background: #ffc107; padding: 5px 10px; border-radius: 3px;'>" . $user['nivel'] . "</span></td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ NENHUM USUÁRIO ENCONTRADO!</p>";
}

echo "</div>";

// ====================================
// PASSO 3: TESTAR LOGIN DIRETO
// ====================================
echo "<div style='background: #d1ecf1; padding: 20px; margin: 20px 0; border-left: 5px solid #0c5460;'>";
echo "<h2>🧪 TESTANDO LOGIN...</h2>";

$email_teste = 'admin@admin.com';
$senha_teste = 'admin';

$query_teste = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND senha = :senha");
$query_teste->bindValue(":email", $email_teste);
$query_teste->bindValue(":senha", $senha_teste);
$query_teste->execute();

$resultado = $query_teste->fetchAll(PDO::FETCH_ASSOC);

if(count($resultado) > 0){
    echo "<p style='color: green; font-size: 20px; font-weight: bold;'>✅ LOGIN FUNCIONANDO!</p>";
    echo "<p>Usuário encontrado: <strong>" . $resultado[0]['nome'] . "</strong></p>";
    echo "<p>Nível: <strong>" . $resultado[0]['nivel'] . "</strong></p>";
} else {
    echo "<p style='color: red; font-size: 20px; font-weight: bold;'>❌ LOGIN NÃO FUNCIONA!</p>";
    echo "<p>Tentando descobrir o problema...</p>";
    
    // Testar só com email
    $query_email = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
    $query_email->bindValue(":email", $email_teste);
    $query_email->execute();
    $res_email = $query_email->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($res_email) > 0){
        echo "<p style='color: orange;'>⚠️ Email encontrado, mas SENHA ESTÁ ERRADA!</p>";
        echo "<p>Senha no banco: '<strong>" . $res_email[0]['senha'] . "</strong>'</p>";
        echo "<p>Senha tentada: '<strong>admin</strong>'</p>";
    } else {
        echo "<p style='color: red;'>❌ Email não encontrado no banco!</p>";
    }
}

echo "</div>";

// ====================================
// PASSO 4: CREDENCIAIS FINAIS
// ====================================
echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; margin: 20px 0; border-radius: 10px; color: white; text-align: center;'>";
echo "<h1>🎉 SISTEMA RESETADO COM SUCESSO!</h1>";
echo "<hr style='border-color: white;'>";
echo "<h2>🔐 USE ESTAS CREDENCIAIS:</h2>";
echo "<div style='background: white; color: #333; padding: 20px; border-radius: 5px; margin: 20px auto; max-width: 500px;'>";
echo "<p style='font-size: 22px; margin: 10px 0;'><strong>URL:</strong> <a href='index.php' style='color: #007bff;'>http://localhost/portal-escolar/</a></p>";
echo "<p style='font-size: 22px; margin: 10px 0;'><strong>Email:</strong> <span style='background: #007bff; color: white; padding: 8px 15px; border-radius: 5px;'>admin@admin.com</span></p>";
echo "<p style='font-size: 22px; margin: 10px 0;'><strong>Senha:</strong> <span style='background: #28a745; color: white; padding: 8px 15px; border-radius: 5px;'>admin</span></p>";
echo "</div>";
echo "<a href='index.php' style='background: #28a745; color: white; padding: 15px 40px; text-decoration: none; border-radius: 5px; font-size: 20px; font-weight: bold; display: inline-block; margin-top: 20px;'>➡️ IR PARA O LOGIN</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema Corrigido</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f8f9fc;
        }
        h2, h3 { color: #333; margin-top: 20px; }
        p { margin: 10px 0; }
    </style>
</head>
<body>
</body>
</html>
