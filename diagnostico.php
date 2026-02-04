<?php
require_once("conexao.php");

echo "<h1>🔍 Diagnóstico e Correção do Sistema</h1>";
echo "<hr>";

// PASSO 1: Verificar se a tabela usuarios existe
echo "<h3>Passo 1: Verificando tabela 'usuarios'</h3>";
try {
    $query = $pdo->query("SHOW TABLES LIKE 'usuarios'");
    if($query->rowCount() > 0){
        echo "<p style='color: green;'>✅ Tabela 'usuarios' existe!</p>";
    } else {
        echo "<p style='color: red;'>❌ Tabela 'usuarios' NÃO existe!</p>";
        echo "<p>Execute: <a href='instalar.php'>instalar.php</a></p>";
        die();
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
    die();
}

// PASSO 2: Verificar se existe usuário admin
echo "<h3>Passo 2: Verificando usuário Admin</h3>";
try {
    $query = $pdo->query("SELECT * FROM usuarios WHERE nivel = 'Admin'");
    $admins = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($admins) > 0){
        echo "<p style='color: green;'>✅ Encontrado(s) " . count($admins) . " usuário(s) Admin:</p>";
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr style='background: #4e73df; color: white;'>";
        echo "<th>Nome</th><th>Email</th><th>Senha</th><th>CPF</th></tr>";
        
        foreach($admins as $admin){
            echo "<tr>";
            echo "<td>" . $admin['nome'] . "</td>";
            echo "<td><strong>" . $admin['email'] . "</strong></td>";
            echo "<td><strong>" . $admin['senha'] . "</strong></td>";
            echo "<td>" . $admin['cpf'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p style='color: orange;'>⚠️ Nenhum usuário Admin encontrado!</p>";
        echo "<p>Vou criar um usuário admin agora...</p>";
        
        // Criar usuário admin
        $pdo->exec("INSERT INTO usuarios (nome, email, senha, nivel, cpf) VALUES ('Administrador', 'admin@admin.com', 'admin', 'Admin', '000.000.000-00')");
        
        echo "<p style='color: green; font-weight: bold;'>✅ Usuário Admin criado com sucesso!</p>";
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr style='background: #1cc88a; color: white;'>";
        echo "<th>Email (Login)</th><th>Senha</th></tr>";
        echo "<tr>";
        echo "<td><strong>admin@admin.com</strong></td>";
        echo "<td><strong>admin</strong></td>";
        echo "</tr>";
        echo "</table>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

// PASSO 3: Verificar todos os usuários
echo "<h3>Passo 3: Todos os usuários cadastrados</h3>";
try {
    $query = $pdo->query("SELECT * FROM usuarios ORDER BY nivel, nome");
    $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($usuarios) > 0){
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #4e73df; color: white;'>";
        echo "<th>Nome</th><th>Email (Login)</th><th>Senha</th><th>Nível</th></tr>";
        
        foreach($usuarios as $user){
            $cor = $user['nivel'] == 'Admin' ? '#1cc88a' : '#858796';
            echo "<tr style='background: " . $cor . "20;'>";
            echo "<td>" . $user['nome'] . "</td>";
            echo "<td><strong>" . $user['email'] . "</strong></td>";
            echo "<td><strong>" . $user['senha'] . "</strong></td>";
            echo "<td><span style='background: $cor; color: white; padding: 5px 10px; border-radius: 3px;'>" . $user['nivel'] . "</span></td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } else {
        echo "<p style='color: orange;'>Nenhum usuário cadastrado.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

// PASSO 4: Resetar senha do admin (se solicitado)
if(isset($_GET['resetar_admin'])){
    echo "<h3>Passo 4: Resetando senha do Admin</h3>";
    try {
        $pdo->exec("UPDATE usuarios SET senha = 'admin', email = 'admin@admin.com' WHERE nivel = 'Admin'");
        echo "<p style='color: green; font-weight: bold;'>✅ Senha resetada com sucesso!</p>";
        echo "<p><strong>Login:</strong> admin@admin.com</p>";
        echo "<p><strong>Senha:</strong> admin</p>";
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<h2 style='color: green; text-align: center; padding: 20px; background: #d4edda; border-radius: 5px;'>";
echo "✅ DIAGNÓSTICO CONCLUÍDO!";
echo "</h2>";

echo "<div style='background: #fff3cd; padding: 20px; border-radius: 5px; margin: 20px 0; border-left: 5px solid #ffc107;'>";
echo "<h3>🔐 CREDENCIAIS DE ACESSO:</h3>";
echo "<p style='font-size: 18px;'><strong>URL:</strong> <a href='index.php'>http://localhost/portal-escolar/</a></p>";
echo "<p style='font-size: 18px;'><strong>Email:</strong> <span style='background: #4e73df; color: white; padding: 5px 15px; border-radius: 3px;'>admin@admin.com</span></p>";
echo "<p style='font-size: 18px;'><strong>Senha:</strong> <span style='background: #1cc88a; color: white; padding: 5px 15px; border-radius: 3px;'>admin</span></p>";
echo "</div>";

echo "<div style='text-align: center; margin: 30px 0;'>";
echo "<a href='?resetar_admin=1' style='background: #e74a3b; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; font-weight: bold;'>🔄 RESETAR SENHA DO ADMIN</a>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; font-weight: bold;'>🔐 IR PARA LOGIN</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico do Sistema</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 30px auto;
            padding: 30px;
            background: #f8f9fc;
        }
        h1 { 
            color: white; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        h3 { 
            color: #4e73df; 
            margin-top: 30px;
            padding: 12px;
            background: #e3f2fd;
            border-left: 5px solid #4e73df;
            border-radius: 3px;
        }
        table { margin: 20px 0; }
        p { padding: 8px; margin: 8px 0; }
    </style>
</head>
<body>
</body>
</html>
