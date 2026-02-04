<?php
require_once("conexao.php");

echo "<h1 style='background: #28a745; color: white; padding: 20px; text-align: center;'>✅ CRIANDO ALUNO DEFINITIVO</h1>";

$cpf_aluno = '99999999999';
$matricula = '20260888';
$senha = '20082006';

try {
    // DELETAR SE JÁ EXISTE
    $pdo->exec("DELETE FROM usuarios WHERE cpf = '$cpf_aluno'");
    $pdo->exec("DELETE FROM alunos WHERE cpf = '$cpf_aluno'");
    $pdo->exec("DELETE FROM alunos WHERE matricula = '$matricula'");
    
    echo "<p style='color: green;'>✓ Limpeza feita</p>";
    
    // CRIAR ALUNO
    $sql_aluno = "INSERT INTO alunos (nome, email, cpf, telefone, data_nascimento, sexo, foto, matricula, data_cadastro) 
                  VALUES ('Maria Silva', 'maria@teste.com', '$cpf_aluno', '11988888888', '2006-08-20', 'F', 'sem-foto.jpg', '$matricula', CURDATE())";
    
    $pdo->exec($sql_aluno);
    echo "<p style='color: green; font-weight: bold;'>✅ Aluno criado na tabela ALUNOS!</p>";
    
    // CRIAR USUÁRIO
    $sql_usuario = "INSERT INTO usuarios (nome, email, cpf, senha, nivel) 
                    VALUES ('Maria Silva', 'maria@teste.com', '$cpf_aluno', '$senha', 'aluno')";
    
    $pdo->exec($sql_usuario);
    echo "<p style='color: green; font-weight: bold;'>✅ Usuário criado na tabela USUARIOS!</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ ERRO: " . $e->getMessage() . "</p>";
    die();
}

// VERIFICAR
echo "<hr>";
echo "<h2>🔍 VERIFICAÇÃO:</h2>";

$check_aluno = $pdo->query("SELECT * FROM alunos WHERE matricula = '$matricula'");
$aluno = $check_aluno->fetch(PDO::FETCH_ASSOC);

if($aluno){
    echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ Aluno encontrado na tabela ALUNOS!</p>";
    echo "<pre>";
    print_r($aluno);
    echo "</pre>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ ALUNO NÃO ENCONTRADO!</p>";
}

$check_usuario = $pdo->query("SELECT * FROM usuarios WHERE cpf = '$cpf_aluno'");
$usuario = $check_usuario->fetch(PDO::FETCH_ASSOC);

if($usuario){
    echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅ Usuário encontrado na tabela USUARIOS!</p>";
    echo "<pre>";
    print_r($usuario);
    echo "</pre>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ USUÁRIO NÃO ENCONTRADO!</p>";
}

// TESTAR LOGIN
echo "<hr>";
echo "<h2>🧪 TESTE DE LOGIN:</h2>";

$teste = $pdo->prepare("SELECT u.* FROM alunos a 
                       INNER JOIN usuarios u ON u.cpf = a.cpf 
                       WHERE a.matricula = :mat AND u.senha = :senha");
$teste->execute([':mat' => $matricula, ':senha' => $senha]);
$result = $teste->fetch(PDO::FETCH_ASSOC);

if($result){
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
    echo "<p style='color: green; font-size: 24px; font-weight: bold;'>✅✅✅ LOGIN VAI FUNCIONAR AGORA!</p>";
    echo "</div>";
} else {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 5px;'>";
    echo "<p style='color: red; font-size: 24px; font-weight: bold;'>❌ AINDA NÃO FUNCIONA!</p>";
    echo "</div>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Aluno Criado</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background: #f8f9fc;
        }
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
        .credenciais {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        .info {
            background: white;
            color: #333;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 22px;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 20px;
            font-weight: bold;
            margin: 20px 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    
    <div class="credenciais">
        <h1>🎉 ALUNO CRIADO COM SUCESSO!</h1>
        <h2>👨‍🎓 Use estas credenciais:</h2>
        <div class="info">Login: 20260888</div>
        <div class="info">Senha: 20082006</div>
        <a href="index.php" class="btn">🚀 FAZER LOGIN AGORA</a>
    </div>
    
</body>
</html>
