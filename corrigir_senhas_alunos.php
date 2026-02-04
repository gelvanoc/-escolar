<?php
require_once("conexao.php");

echo "<h1>🔧 CORRIGINDO SENHAS DOS ALUNOS</h1>";
echo "<hr>";

// ===============================================
// CORRIGIR SENHAS DOS ALUNOS (REMOVER BARRAS)
// ===============================================
echo "<h2>Passo 1: Atualizando senhas (removendo barras)</h2>";

try {
    // Buscar todos os alunos
    $query = $pdo->query("SELECT * FROM alunos");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $corrigidos = 0;
    
    foreach($alunos as $aluno){
        if($aluno['data_nascimento']){
            // Criar senha SEM barras (apenas números)
            $senha_sem_barras = date('dmY', strtotime($aluno['data_nascimento']));
            
            // Atualizar na tabela usuarios
            $pdo->exec("UPDATE usuarios SET senha = '$senha_sem_barras' WHERE cpf = '".$aluno['cpf']."' AND nivel = 'aluno'");
            
            echo "<p style='color: green;'>✅ <strong>" . $aluno['nome'] . "</strong> - Senha: <strong style='color: blue;'>$senha_sem_barras</strong></p>";
            $corrigidos++;
        }
    }
    
    echo "<hr>";
    echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ $corrigidos senha(s) corrigida(s)!</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

// ===============================================
// MOSTRAR CREDENCIAIS ATUALIZADAS
// ===============================================
echo "<hr>";
echo "<div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; border-radius: 10px; color: white; margin: 20px 0;'>";
echo "<h1 style='text-align: center;'>🔐 CREDENCIAIS ATUALIZADAS</h1>";

// ADMIN
echo "<div style='background: white; color: #333; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h2 style='color: #4e73df;'>👨‍💼 ADMINISTRADOR</h2>";
echo "<p style='font-size: 18px;'><strong>Email:</strong> <span style='background: #4e73df; color: white; padding: 8px 15px; border-radius: 3px;'>admin@admin.com</span></p>";
echo "<p style='font-size: 18px;'><strong>Senha:</strong> <span style='background: #1cc88a; color: white; padding: 8px 15px; border-radius: 3px;'>admin</span></p>";
echo "</div>";

// ALUNOS
if(count($alunos) > 0){
    foreach($alunos as $aluno){
        $matricula = $aluno['matricula'] ?? '-';
        $senha = date('dmY', strtotime($aluno['data_nascimento']));
        
        echo "<div style='background: white; color: #333; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
        echo "<h2 style='color: #f6c23e;'>👨‍🎓 " . $aluno['nome'] . "</h2>";
        echo "<p style='font-size: 18px;'><strong>Login (Matrícula):</strong> <span style='background: #f6c23e; color: #333; padding: 8px 15px; border-radius: 3px;'>$matricula</span></p>";
        echo "<p style='font-size: 18px;'><strong>Senha (SEM barras):</strong> <span style='background: #36b9cc; color: white; padding: 8px 15px; border-radius: 3px;'>$senha</span></p>";
        echo "<p style='color: #666;'><em>Exemplo: se nasceu em 15/03/2005, a senha é: 15032005</em></p>";
        echo "</div>";
    }
}

echo "</div>";

// ===============================================
// TESTAR LOGIN
// ===============================================
echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h2>🧪 TESTE DE LOGIN</h2>";

if(count($alunos) > 0){
    $aluno_teste = $alunos[0];
    $matricula_teste = $aluno_teste['matricula'];
    $cpf_teste = $aluno_teste['cpf'];
    $senha_teste = date('dmY', strtotime($aluno_teste['data_nascimento']));
    
    echo "<p><strong>Testando login do aluno:</strong> " . $aluno_teste['nome'] . "</p>";
    echo "<p>Matrícula: <strong>$matricula_teste</strong></p>";
    echo "<p>Senha: <strong>$senha_teste</strong></p>";
    
    // Testar login
    $teste = $pdo->prepare("SELECT u.* FROM alunos a 
                           INNER JOIN usuarios u ON u.cpf = a.cpf 
                           WHERE a.matricula = :matricula AND u.senha = :senha");
    $teste->bindValue(":matricula", $matricula_teste);
    $teste->bindValue(":senha", $senha_teste);
    $teste->execute();
    $result = $teste->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($result) > 0){
        echo "<p style='color: green; font-size: 20px; font-weight: bold;'>✅ LOGIN DO ALUNO FUNCIONA!</p>";
    } else {
        echo "<p style='color: red; font-size: 20px; font-weight: bold;'>❌ LOGIN DO ALUNO NÃO FUNCIONA!</p>";
    }
}

echo "</div>";

echo "<div style='text-align: center; margin: 30px 0;'>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 20px 50px; text-decoration: none; border-radius: 10px; font-size: 20px; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.2);'>🚀 TESTAR LOGIN AGORA</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Senhas Corrigidas</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f8f9fc;
        }
        h1, h2 { color: #333; }
    </style>
</head>
<body>
</body>
</html>
