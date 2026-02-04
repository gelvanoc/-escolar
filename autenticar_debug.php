<?php 
require_once("conexao.php");
@session_start();

// Pegar o que foi enviado
$login = isset($_POST['email']) ? $_POST['email'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>DEBUG - Sistema de Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 20px auto;
            padding: 20px;
            background: #f8f9fc;
        }
        .debug-box {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 5px;
            border-left: 5px solid #4e73df;
        }
        .success { border-left-color: #28a745; background: #d4edda; }
        .error { border-left-color: #dc3545; background: #f8d7da; }
        .warning { border-left-color: #ffc107; background: #fff3cd; }
        pre {
            background: #f4f4f4;
            padding: 10px;
            border-radius: 3px;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #4e73df;
            color: white;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px 5px;
        }
    </style>
</head>
<body>
    <h1>🔍 DEBUG DO LOGIN</h1>
    
    <div class="debug-box warning">
        <h2>📥 Dados Recebidos do Formulário</h2>
        <pre>Login digitado: "<?php echo htmlspecialchars($login); ?>"
Senha digitada: "<?php echo htmlspecialchars($senha); ?>"

Tamanho do login: <?php echo strlen($login); ?> caracteres
Tamanho da senha: <?php echo strlen($senha); ?> caracteres</pre>
    </div>
    
    <?php
    // BUSCA 1: Por email
    echo "<div class='debug-box'>";
    echo "<h2>🔎 Busca 1: Por EMAIL</h2>";
    
    try {
        $query1 = $pdo->prepare("SELECT * FROM usuarios WHERE email = :login");
        $query1->execute([':login' => $login]);
        $result1 = $query1->fetch(PDO::FETCH_ASSOC);
        
        if($result1){
            echo "<p style='color: green; font-weight: bold;'>✅ Usuário encontrado com este email!</p>";
            echo "<table>";
            echo "<tr><th>Campo</th><th>Valor no Banco</th></tr>";
            echo "<tr><td>Nome</td><td>" . $result1['nome'] . "</td></tr>";
            echo "<tr><td>Email</td><td><strong>" . $result1['email'] . "</strong></td></tr>";
            echo "<tr><td>Senha no Banco</td><td><strong style='color: red;'>" . $result1['senha'] . "</strong></td></tr>";
            echo "<tr><td>Nível</td><td>" . $result1['nivel'] . "</td></tr>";
            echo "</table>";
            
            // Comparar senhas
            $senha_banco = $result1['senha'];
            $senha_digitada = $senha;
            
            echo "<h3>🔐 Comparação de Senhas:</h3>";
            echo "<pre>Senha no banco    : \"$senha_banco\" (tamanho: " . strlen($senha_banco) . ")
Senha digitada    : \"$senha_digitada\" (tamanho: " . strlen($senha_digitada) . ")
Senhas são iguais?: " . ($senha_banco === $senha_digitada ? "SIM ✅" : "NÃO ❌") . "</pre>";
            
            if($senha_banco === $senha_digitada){
                echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅✅✅ LOGIN DEVERIA FUNCIONAR!</p>";
                echo "<p>Se não funcionou, o problema está na sessão ou redirecionamento.</p>";
                echo "</div>";
            } else {
                echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                echo "<p style='color: red; font-size: 18px; font-weight: bold;'>❌ SENHA INCORRETA!</p>";
                echo "<p><strong>Use esta senha:</strong> <code style='background: #fff; padding: 5px 10px; border-radius: 3px; font-size: 16px;'>" . $senha_banco . "</code></p>";
                echo "</div>";
            }
            
        } else {
            echo "<p style='color: orange;'>⚠️ Nenhum usuário encontrado com este email.</p>";
        }
    } catch(Exception $e) {
        echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
    }
    
    echo "</div>";
    
    // BUSCA 2: Por matrícula
    echo "<div class='debug-box'>";
    echo "<h2>🔎 Busca 2: Por MATRÍCULA</h2>";
    
    try {
        // Verificar se coluna matricula existe
        $check = $pdo->query("SHOW COLUMNS FROM alunos LIKE 'matricula'");
        
        if($check->rowCount() > 0){
            echo "<p style='color: green;'>✅ Coluna matrícula existe!</p>";
            
            $query2 = $pdo->prepare("SELECT u.*, a.matricula FROM alunos a 
                                    INNER JOIN usuarios u ON u.cpf = a.cpf 
                                    WHERE a.matricula = :matricula");
            $query2->execute([':matricula' => $login]);
            $result2 = $query2->fetch(PDO::FETCH_ASSOC);
            
            if($result2){
                echo "<p style='color: green; font-weight: bold;'>✅ Aluno encontrado com esta matrícula!</p>";
                echo "<table>";
                echo "<tr><th>Campo</th><th>Valor no Banco</th></tr>";
                echo "<tr><td>Nome</td><td>" . $result2['nome'] . "</td></tr>";
                echo "<tr><td>Matrícula</td><td><strong>" . $result2['matricula'] . "</strong></td></tr>";
                echo "<tr><td>Senha no Banco</td><td><strong style='color: red;'>" . $result2['senha'] . "</strong></td></tr>";
                echo "<tr><td>Nível</td><td>" . $result2['nivel'] . "</td></tr>";
                echo "</table>";
                
                $senha_banco = $result2['senha'];
                $senha_digitada = $senha;
                
                echo "<h3>🔐 Comparação de Senhas:</h3>";
                echo "<pre>Senha no banco    : \"$senha_banco\" (tamanho: " . strlen($senha_banco) . ")
Senha digitada    : \"$senha_digitada\" (tamanho: " . strlen($senha_digitada) . ")
Senhas são iguais?: " . ($senha_banco === $senha_digitada ? "SIM ✅" : "NÃO ❌") . "</pre>";
                
                if($senha_banco === $senha_digitada){
                    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                    echo "<p style='color: green; font-size: 18px; font-weight: bold;'>✅✅✅ LOGIN DEVERIA FUNCIONAR!</p>";
                    echo "</div>";
                } else {
                    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0;'>";
                    echo "<p style='color: red; font-size: 18px; font-weight: bold;'>❌ SENHA INCORRETA!</p>";
                    echo "<p><strong>Use esta senha:</strong> <code style='background: #fff; padding: 5px 10px; border-radius: 3px; font-size: 16px;'>" . $senha_banco . "</code></p>";
                    echo "</div>";
                }
                
            } else {
                echo "<p style='color: orange;'>⚠️ Nenhum aluno encontrado com esta matrícula.</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Coluna matrícula NÃO existe!</p>";
            echo "<p><a href='teste_final.php' class='btn'>Criar coluna agora</a></p>";
        }
        
    } catch(Exception $e) {
        echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
    }
    
    echo "</div>";
    
    // TODOS OS USUÁRIOS
    echo "<div class='debug-box'>";
    echo "<h2>👥 TODOS os usuários no banco:</h2>";
    $query_all = $pdo->query("SELECT * FROM usuarios ORDER BY nivel");
    $all_users = $query_all->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table>";
    echo "<tr><th>Nome</th><th>Email</th><th>Senha</th><th>Nível</th></tr>";
    foreach($all_users as $u){
        echo "<tr>";
        echo "<td>" . $u['nome'] . "</td>";
        echo "<td><strong>" . $u['email'] . "</strong></td>";
        echo "<td><strong style='color: red;'>" . $u['senha'] . "</strong></td>";
        echo "<td>" . $u['nivel'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    ?>
    
    <div style="text-align: center; margin: 30px 0;">
        <a href="teste_final.php" class="btn" style="background: #007bff;">🔧 Preparar Sistema</a>
        <a href="index.php" class="btn" style="background: #28a745;">🔐 Tentar Login Novamente</a>
    </div>
    
</body>
</html>
