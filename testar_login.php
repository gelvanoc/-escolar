<?php
require_once("conexao.php");

echo "<h1>🔍 DIAGNÓSTICO COMPLETO DE LOGIN</h1>";
echo "<hr>";

// ===============================================
// VER TODOS OS USUÁRIOS
// ===============================================
echo "<h2>👥 Usuários cadastrados:</h2>";

$query = $pdo->query("SELECT * FROM usuarios ORDER BY nivel");
$usuarios = $query->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #4e73df; color: white;'>";
echo "<th>ID</th><th>Nome</th><th>Email</th><th>Senha</th><th>Nível</th><th>CPF</th></tr>";

foreach($usuarios as $user){
    $cor = $user['nivel'] == 'Admin' ? '#d4edda' : '#fff3cd';
    echo "<tr style='background: $cor;'>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['nome'] . "</td>";
    echo "<td><strong>" . $user['email'] . "</strong></td>";
    echo "<td><strong style='color: red;'>" . $user['senha'] . "</strong></td>";
    echo "<td>" . $user['nivel'] . "</td>";
    echo "<td>" . $user['cpf'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// ===============================================
// VER TODOS OS ALUNOS
// ===============================================
echo "<h2>👨‍🎓 Alunos cadastrados:</h2>";

$query2 = $pdo->query("SELECT * FROM alunos");
$alunos = $query2->fetchAll(PDO::FETCH_ASSOC);

if(count($alunos) > 0){
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr style='background: #f6c23e; color: white;'>";
    echo "<th>ID</th><th>Nome</th><th>Matrícula</th><th>CPF</th><th>Data Nascimento</th><th>Email</th></tr>";
    
    foreach($alunos as $aluno){
        $data_nasc_formatada = $aluno['data_nascimento'] ? date('d/m/Y', strtotime($aluno['data_nascimento'])) : '-';
        
        echo "<tr>";
        echo "<td>" . $aluno['id'] . "</td>";
        echo "<td>" . $aluno['nome'] . "</td>";
        echo "<td><strong style='color: blue;'>" . ($aluno['matricula'] ?? '-') . "</strong></td>";
        echo "<td>" . $aluno['cpf'] . "</td>";
        echo "<td><strong style='color: red;'>" . $data_nasc_formatada . "</strong></td>";
        echo "<td>" . $aluno['email'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: orange;'>Nenhum aluno cadastrado.</p>";
}

// ===============================================
// TESTAR LOGIN DO ADMIN
// ===============================================
echo "<hr>";
echo "<h2>🧪 TESTE 1: Login do Admin</h2>";

$email_admin = 'admin@admin.com';
$senha_admin = 'admin';

$teste1 = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND senha = :senha");
$teste1->bindValue(":email", $email_admin);
$teste1->bindValue(":senha", $senha_admin);
$teste1->execute();
$result1 = $teste1->fetchAll(PDO::FETCH_ASSOC);

if(count($result1) > 0){
    echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ LOGIN ADMIN FUNCIONA!</p>";
    echo "<p>Email: <strong>admin@admin.com</strong></p>";
    echo "<p>Senha: <strong>admin</strong></p>";
} else {
    echo "<p style='color: red; font-size: 18px; font-weight: bold;'>❌ LOGIN ADMIN NÃO FUNCIONA!</p>";
}

// ===============================================
// TESTAR LOGIN DO ALUNO
// ===============================================
echo "<h2>🧪 TESTE 2: Login do Aluno</h2>";

if(count($alunos) > 0){
    $aluno_teste = $alunos[0];
    $matricula_teste = $aluno_teste['matricula'];
    $cpf_teste = $aluno_teste['cpf'];
    $data_nasc = $aluno_teste['data_nascimento'];
    $senha_teste = date('d/m/Y', strtotime($data_nasc));
    
    echo "<p><strong>Testando com:</strong></p>";
    echo "<ul>";
    echo "<li>Matrícula: <strong style='color: blue;'>$matricula_teste</strong></li>";
    echo "<li>Senha esperada: <strong style='color: red;'>$senha_teste</strong></li>";
    echo "</ul>";
    
    // Buscar usuário do aluno
    $teste2 = $pdo->prepare("SELECT * FROM usuarios WHERE cpf = :cpf");
    $teste2->bindValue(":cpf", $cpf_teste);
    $teste2->execute();
    $user_aluno = $teste2->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($user_aluno) > 0){
        $senha_no_banco = $user_aluno[0]['senha'];
        echo "<p>Senha no banco: <strong style='color: red;'>$senha_no_banco</strong></p>";
        
        if($senha_no_banco == $senha_teste){
            echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ SENHA DO ALUNO CORRETA!</p>";
        } else {
            echo "<p style='color: orange; font-size: 18px; font-weight: bold;'>⚠️ SENHA DO ALUNO DIFERENTE!</p>";
            echo "<p>Vou corrigir agora...</p>";
            
            $pdo->exec("UPDATE usuarios SET senha = '$senha_teste' WHERE cpf = '$cpf_teste'");
            echo "<p style='color: green;'>✅ Senha corrigida!</p>";
        }
        
        // Testar login por matrícula
        echo "<h3>Testando login por matrícula:</h3>";
        
        $teste3 = $pdo->prepare("SELECT u.* FROM alunos a 
                                 INNER JOIN usuarios u ON u.cpf = a.cpf 
                                 WHERE a.matricula = :matricula AND u.senha = :senha");
        $teste3->bindValue(":matricula", $matricula_teste);
        $teste3->bindValue(":senha", $senha_teste);
        $teste3->execute();
        $result3 = $teste3->fetchAll(PDO::FETCH_ASSOC);
        
        if(count($result3) > 0){
            echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ LOGIN POR MATRÍCULA FUNCIONA!</p>";
        } else {
            echo "<p style='color: red; font-size: 18px; font-weight: bold;'>❌ LOGIN POR MATRÍCULA NÃO FUNCIONA!</p>";
            echo "<p>Possível problema: coluna matricula não existe ou está NULL</p>";
        }
        
    } else {
        echo "<p style='color: red;'>❌ Usuário do aluno não encontrado na tabela usuarios!</p>";
    }
    
} else {
    echo "<p style='color: orange;'>Nenhum aluno para testar.</p>";
}

// ===============================================
// CREDENCIAIS FINAIS
// ===============================================
echo "<hr>";
echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h2>🔐 CREDENCIAIS PARA USO:</h2>";

echo "<h3>👨‍💼 ADMINISTRADOR:</h3>";
echo "<ul>";
echo "<li><strong>Email:</strong> admin@admin.com</li>";
echo "<li><strong>Senha:</strong> admin</li>";
echo "</ul>";

if(count($alunos) > 0){
    $aluno = $alunos[0];
    $mat = $aluno['matricula'];
    $senha_aluno = date('d/m/Y', strtotime($aluno['data_nascimento']));
    
    echo "<h3>👨‍🎓 ALUNO (". $aluno['nome'] ."):</h3>";
    echo "<ul>";
    echo "<li><strong>Login (Matrícula):</strong> $mat</li>";
    echo "<li><strong>Senha:</strong> $senha_aluno</li>";
    echo "</ul>";
}

echo "</div>";

echo "<div style='text-align: center; margin: 30px 0;'>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 15px 40px; text-decoration: none; border-radius: 5px; font-size: 18px; font-weight: bold;'>🚀 IR PARA O LOGIN</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Diagnóstico de Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background: #f8f9fc;
        }
        h1, h2, h3 { color: #333; }
        table { margin: 20px 0; }
        ul { font-size: 16px; line-height: 1.8; }
    </style>
</head>
<body>
</body>
</html>
