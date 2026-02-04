<?php
require_once("conexao.php");

echo "<h1 style='text-align: center; background: #4e73df; color: white; padding: 20px;'>🎂 Adicionando Campo IDADE</h1>";

echo "<div style='max-width: 900px; margin: 20px auto; padding: 20px; font-family: Arial, sans-serif;'>";

$tabelas = ['alunos', 'professores', 'responsaveis'];
$sucesso = 0;
$ja_existe = 0;
$erro = 0;

foreach ($tabelas as $tabela) {
    echo "<h3 style='color: #4e73df;'>📋 Tabela: <code>$tabela</code></h3>";
    
    try {
        // Verificar se a tabela existe
        $check_table = $pdo->query("SHOW TABLES LIKE '$tabela'");
        if ($check_table->rowCount() == 0) {
            echo "<p style='color: orange;'>⚠️ Tabela '$tabela' não existe. Pulando...</p>";
            continue;
        }
        
        // Verificar se a coluna idade já existe
        $check_column = $pdo->query("SHOW COLUMNS FROM $tabela LIKE 'idade'");
        
        if ($check_column->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Campo 'idade' já existe na tabela '$tabela'.</p>";
            $ja_existe++;
        } else {
            // Adicionar coluna idade
            try {
                $pdo->exec("ALTER TABLE $tabela ADD COLUMN `idade` INT(11) DEFAULT NULL AFTER `data_nascimento`");
                echo "<p style='color: green; font-weight: bold;'>✅ Campo 'idade' adicionado na tabela '$tabela'!</p>";
                
                // Calcular idade para registros existentes
                $pdo->exec("UPDATE $tabela SET idade = TIMESTAMPDIFF(YEAR, data_nascimento, CURDATE()) WHERE data_nascimento IS NOT NULL");
                echo "<p style='color: blue;'>📊 Idades calculadas para registros existentes!</p>";
                
                $sucesso++;
            } catch (PDOException $e) {
                echo "<p style='color: red;'>❌ ERRO: " . $e->getMessage() . "</p>";
                $erro++;
            }
        }
        
    } catch (PDOException $e) {
        echo "<p style='color: red;'>❌ ERRO ao processar tabela '$tabela': " . $e->getMessage() . "</p>";
        $erro++;
    }
    
    echo "<hr style='border: 1px solid #ddd;'>";
}

// Resumo
echo "<div style='background: #f8f9fc; padding: 20px; border-radius: 10px; margin-top: 20px;'>";
echo "<h2 style='color: #4e73df; text-align: center;'>📊 RESUMO</h2>";
echo "<table style='width: 100%; border-collapse: collapse;'>";
echo "<tr><td style='padding: 10px;'><strong>✅ Campo adicionado com sucesso:</strong></td><td style='text-align: right; font-size: 24px; color: green;'><strong>$sucesso</strong></td></tr>";
echo "<tr><td style='padding: 10px;'><strong>✓ Já existia:</strong></td><td style='text-align: right; font-size: 24px; color: blue;'><strong>$ja_existe</strong></td></tr>";
echo "<tr><td style='padding: 10px;'><strong>❌ Erros encontrados:</strong></td><td style='text-align: right; font-size: 24px; color: red;'><strong>$erro</strong></td></tr>";
echo "</table>";
echo "</div>";

if ($erro == 0) {
    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center;'>";
    echo "<h2>✅ SUCESSO TOTAL!</h2>";
    echo "<p style='font-size: 18px;'>O campo 'idade' foi adicionado em todas as tabelas!</p>";
    echo "<p style='font-size: 16px;'>Agora você pode cadastrar a data de nascimento e a idade será calculada automaticamente!</p>";
    echo "</div>";
}

echo "<p style='text-align: center; margin-top: 30px;'><a href='painel-adm/index.php' style='background: #4e73df; color: white; padding: 15px 40px; text-decoration: none; border-radius: 50px; font-size: 18px; display: inline-block;'>🏠 VOLTAR AO PAINEL</a></p>";

echo "</div>";
?>

<style>
    body {
        background: #f8f9fc;
        margin: 0;
        padding: 0;
    }
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    th {
        background: #4e73df;
        color: white;
    }
    code {
        background: #f4f4f4;
        padding: 2px 6px;
        border-radius: 3px;
        font-family: 'Courier New', monospace;
    }
</style>
