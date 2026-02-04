<?php
require_once("conexao.php");

echo "<h1>🔧 Criando Coluna Matrícula</h1>";
echo "<hr>";

// PASSO 1: Adicionar coluna matricula
echo "<h3>Passo 1: Adicionando coluna matricula na tabela alunos</h3>";

$sql1 = "ALTER TABLE alunos ADD matricula VARCHAR(20) NULL";

try {
    $pdo->exec($sql1);
    echo "<p style='color: green; font-weight: bold; font-size: 18px;'>✅ COLUNA MATRICULA CRIADA COM SUCESSO!</p>";
} catch (PDOException $e) {
    $erro = $e->getMessage();
    
    if(stripos($erro, 'Duplicate') !== false || stripos($erro, 'exists') !== false){
        echo "<p style='color: blue; font-weight: bold;'>ℹ️ A coluna 'matricula' já existe!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>❌ ERRO: " . $erro . "</p>";
        echo "<p style='color: orange;'>Tente executar este SQL manualmente no phpMyAdmin:</p>";
        echo "<pre style='background: #f4f4f4; padding: 10px; border: 1px solid #ddd;'>$sql1</pre>";
        die();
    }
}

// PASSO 2: Verificar se a coluna foi criada
echo "<h3>Passo 2: Verificando se a coluna existe</h3>";

try {
    $check = $pdo->query("SHOW COLUMNS FROM alunos LIKE 'matricula'");
    $result = $check->fetchAll();
    
    if(count($result) > 0){
        echo "<p style='color: green; font-weight: bold;'>✅ Coluna 'matricula' CONFIRMADA!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>❌ Coluna 'matricula' NÃO FOI CRIADA!</p>";
        echo "<p>Por favor, execute manualmente no phpMyAdmin:</p>";
        echo "<pre style='background: #f4f4f4; padding: 10px;'>ALTER TABLE alunos ADD matricula VARCHAR(20) NULL;</pre>";
        die();
    }
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro ao verificar: " . $e->getMessage() . "</p>";
    die();
}

// PASSO 3: Gerar matrículas para alunos existentes
echo "<h3>Passo 3: Gerando matrículas</h3>";

try {
    // Buscar todos os alunos
    $query = $pdo->query("SELECT id, nome, matricula FROM alunos");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $ano = date('Y');
    $geradas = 0;
    
    echo "<ul>";
    foreach($alunos as $aluno){
        if(empty($aluno['matricula'])){
            $nova_matricula = $ano . str_pad($aluno['id'], 4, '0', STR_PAD_LEFT);
            $pdo->exec("UPDATE alunos SET matricula = '$nova_matricula' WHERE id = " . $aluno['id']);
            echo "<li><strong>" . $aluno['nome'] . "</strong> → Matrícula: <span style='color: blue; font-weight: bold;'>$nova_matricula</span></li>";
            $geradas++;
        } else {
            echo "<li>" . $aluno['nome'] . " → Matrícula: " . $aluno['matricula'] . " (já existia)</li>";
        }
    }
    echo "</ul>";
    
    echo "<p style='color: green; font-weight: bold;'>✅ $geradas matrícula(s) gerada(s)!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro ao gerar matrículas: " . $e->getMessage() . "</p>";
}

// PASSO 4: Configurar senhas
echo "<h3>Passo 4: Configurando senhas (data de nascimento)</h3>";

try {
    $query = $pdo->query("SELECT id, nome, cpf, data_nascimento FROM alunos");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $senhas_atualizadas = 0;
    
    foreach($alunos as $aluno){
        if($aluno['data_nascimento']){
            $senha = date('d/m/Y', strtotime($aluno['data_nascimento']));
            
            // Verificar se o usuário existe
            $check = $pdo->query("SELECT id FROM usuarios WHERE cpf = '".$aluno['cpf']."'");
            if($check->rowCount() > 0){
                $pdo->exec("UPDATE usuarios SET senha = '$senha' WHERE cpf = '".$aluno['cpf']."'");
                $senhas_atualizadas++;
            }
        }
    }
    
    echo "<p style='color: green; font-weight: bold;'>✅ $senhas_atualizadas senha(s) configurada(s)!</p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

// PASSO 5: Mostrar credenciais
echo "<h3>Passo 5: 🔐 CREDENCIAIS DOS ALUNOS</h3>";

try {
    $query = $pdo->query("SELECT nome, matricula, data_nascimento FROM alunos ORDER BY id");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($alunos) > 0){
        echo "<table border='1' cellpadding='15' style='border-collapse: collapse; width: 100%; margin: 20px 0;'>";
        echo "<tr style='background: #4e73df; color: white;'>";
        echo "<th>NOME DO ALUNO</th>";
        echo "<th>LOGIN (Matrícula)</th>";
        echo "<th>SENHA (Data Nascimento)</th>";
        echo "</tr>";
        
        foreach($alunos as $aluno){
            $senha = $aluno['data_nascimento'] ? date('d/m/Y', strtotime($aluno['data_nascimento'])) : '-';
            $matricula = $aluno['matricula'] ? $aluno['matricula'] : '-';
            
            echo "<tr>";
            echo "<td>" . $aluno['nome'] . "</td>";
            echo "<td style='text-align: center; font-size: 18px; font-weight: bold; color: #4e73df;'>" . $matricula . "</td>";
            echo "<td style='text-align: center; font-size: 18px; font-weight: bold; color: #1cc88a;'>" . $senha . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p style='color: orange;'>⚠️ Nenhum aluno cadastrado.</p>";
        echo "<p>Crie um aluno no painel administrativo primeiro!</p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2 style='color: green; text-align: center; padding: 20px; background: #d4edda; border-radius: 5px;'>
    ✅ PROCESSO CONCLUÍDO COM SUCESSO!
</h2>";

echo "<div style='background: #e3f2fd; padding: 20px; border-radius: 5px; margin: 20px 0;'>";
echo "<h3>📋 Como fazer login como aluno:</h3>";
echo "<ol style='font-size: 16px;'>";
echo "<li>Vá para: <strong>http://localhost/portal-escolar/</strong></li>";
echo "<li>No campo <strong>Email ou Matrícula</strong>, digite a <strong>MATRÍCULA</strong> (ex: 20260001)</li>";
echo "<li>No campo <strong>Senha</strong>, digite a <strong>DATA DE NASCIMENTO</strong> no formato dd/mm/aaaa (ex: 15/03/2005)</li>";
echo "<li>Clique em <strong>Entrar</strong></li>";
echo "</ol>";
echo "</div>";

echo "<div style='text-align: center; margin: 30px 0;'>";
echo "<a href='painel-adm' style='background: #4e73df; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; font-size: 16px; font-weight: bold;'>🔧 PAINEL ADMIN</a>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px; font-size: 16px; font-weight: bold;'>🔐 FAZER LOGIN</a>";
echo "</div>";

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema de Matrícula Configurado</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1100px;
            margin: 30px auto;
            padding: 30px;
            background: #f8f9fc;
        }
        h1 { 
            color: #2c3e50; 
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
        }
        h3 { 
            color: #4e73df; 
            margin-top: 30px;
            padding: 12px;
            background: #e3f2fd;
            border-left: 5px solid #4e73df;
            border-radius: 3px;
        }
        p { padding: 8px; margin: 8px 0; }
        ul { 
            margin: 15px 0; 
            padding: 10px 20px;
            background: white;
            border-radius: 5px;
        }
        li { margin: 8px 0; padding: 5px; }
    </style>
</head>
<body>
</body>
</html>
