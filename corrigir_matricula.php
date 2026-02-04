<?php
require_once("conexao.php");

echo "<h1>🔧 Correção do Sistema de Matrícula</h1>";
echo "<hr>";

// 1. Adicionar coluna matricula na tabela alunos
echo "<h3>Passo 1: Adicionando coluna matrícula</h3>";
try {
    $sql = "ALTER TABLE alunos ADD COLUMN IF NOT EXISTS matricula VARCHAR(20) NULL";
    $pdo->exec($sql);
    echo "<p style='color: green;'>✓ Comando executado!</p>";
} catch (Exception $e) {
    // Tentar sem IF NOT EXISTS (MySQL mais antigo)
    try {
        $sql = "ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL";
        $pdo->exec($sql);
        echo "<p style='color: green;'>✓ Coluna matricula adicionada!</p>";
    } catch (Exception $e2) {
        if(strpos($e2->getMessage(), 'Duplicate') !== false || strpos($e2->getMessage(), 'exists') !== false){
            echo "<p style='color: blue;'>✓ Coluna matricula já existe!</p>";
        } else {
            echo "<p style='color: red;'>✗ Erro: " . $e2->getMessage() . "</p>";
        }
    }
}

// 2. Verificar se a coluna existe agora
echo "<h3>Passo 2: Verificando estrutura da tabela</h3>";
try {
    $query = $pdo->query("DESCRIBE alunos");
    $colunas = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $matricula_existe = false;
    echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
    echo "<tr><th>Coluna</th><th>Tipo</th></tr>";
    foreach($colunas as $col){
        echo "<tr><td>" . $col['Field'] . "</td><td>" . $col['Type'] . "</td></tr>";
        if($col['Field'] == 'matricula'){
            $matricula_existe = true;
        }
    }
    echo "</table>";
    
    if($matricula_existe){
        echo "<p style='color: green; font-weight: bold;'>✓ Coluna MATRICULA encontrada!</p>";
    } else {
        echo "<p style='color: red; font-weight: bold;'>✗ Coluna MATRICULA NÃO encontrada!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erro ao verificar: " . $e->getMessage() . "</p>";
}

// 3. Gerar matrículas para alunos existentes
echo "<h3>Passo 3: Gerando matrículas automáticas</h3>";
try {
    $query = $pdo->query("SELECT id, nome FROM alunos WHERE matricula IS NULL OR matricula = ''");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($alunos) > 0){
        $ano = date('Y');
        echo "<ul>";
        foreach($alunos as $aluno){
            $matricula = $ano . str_pad($aluno['id'], 4, '0', STR_PAD_LEFT);
            $pdo->exec("UPDATE alunos SET matricula = '$matricula' WHERE id = " . $aluno['id']);
            echo "<li>" . $aluno['nome'] . " → Matrícula: <strong>$matricula</strong></li>";
        }
        echo "</ul>";
        echo "<p style='color: green;'>✓ " . count($alunos) . " matrícula(s) gerada(s)!</p>";
    } else {
        echo "<p style='color: blue;'>✓ Todos os alunos já têm matrícula!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

// 4. Atualizar senhas dos alunos
echo "<h3>Passo 4: Configurando senhas (data de nascimento)</h3>";
try {
    $query = $pdo->query("SELECT a.id, a.nome, a.cpf, a.data_nascimento FROM alunos a");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    $atualizado = 0;
    foreach($alunos as $aluno){
        if($aluno['data_nascimento']){
            $senha = date('d/m/Y', strtotime($aluno['data_nascimento']));
            $pdo->exec("UPDATE usuarios SET senha = '$senha' WHERE cpf = '".$aluno['cpf']."' AND nivel = 'aluno'");
            $atualizado++;
        }
    }
    
    echo "<p style='color: green;'>✓ $atualizado senha(s) atualizada(s)!</p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

// 5. Listar alunos e suas credenciais
echo "<h3>Passo 5: Credenciais dos Alunos</h3>";
try {
    $query = $pdo->query("SELECT a.id, a.nome, a.matricula, a.data_nascimento 
                          FROM alunos a 
                          ORDER BY a.id");
    $alunos = $query->fetchAll(PDO::FETCH_ASSOC);
    
    if(count($alunos) > 0){
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr style='background: #4e73df; color: white;'>
                <th>Nome</th>
                <th>Matrícula (Login)</th>
                <th>Senha</th>
              </tr>";
        
        foreach($alunos as $aluno){
            $senha = $aluno['data_nascimento'] ? date('d/m/Y', strtotime($aluno['data_nascimento'])) : '-';
            echo "<tr>";
            echo "<td>" . $aluno['nome'] . "</td>";
            echo "<td><strong>" . $aluno['matricula'] . "</strong></td>";
            echo "<td><strong>" . $senha . "</strong></td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum aluno cadastrado ainda.</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Erro: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2 style='color: green;'>✅ PROCESSO CONCLUÍDO!</h2>";
echo "<p><strong>Como fazer login como aluno:</strong></p>";
echo "<ol>";
echo "<li>Vá para: <a href='index.php'>http://localhost/portal-escolar/</a></li>";
echo "<li>Use a <strong>MATRÍCULA</strong> como login</li>";
echo "<li>Use a <strong>DATA DE NASCIMENTO</strong> (dd/mm/aaaa) como senha</li>";
echo "</ol>";
echo "<p><a href='painel-adm' style='background: #4e73df; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px;'>PAINEL ADMIN</a>";
echo "<a href='index.php' style='background: #1cc88a; color: white; padding: 12px 25px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 5px;'>TELA DE LOGIN</a></p>";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Correção - Sistema de Matrícula</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
            background: #f8f9fc;
        }
        h1 { color: #333; }
        h3 { 
            color: #4e73df; 
            margin-top: 30px;
            padding: 10px;
            background: #e3f2fd;
            border-left: 4px solid #4e73df;
        }
        p { padding: 5px; margin: 5px 0; }
        table { margin: 15px 0; }
        ul { margin: 10px 0; }
    </style>
</head>
<body>
</body>
</html>
