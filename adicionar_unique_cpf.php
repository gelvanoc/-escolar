<?php
require_once("conexao.php");

echo "<h1 style='text-align: center; background: #4e73df; color: white; padding: 20px;'>🔒 Adicionando UNIQUE ao CPF</h1>";

echo "<div style='max-width: 900px; margin: 20px auto; padding: 20px; font-family: Arial, sans-serif;'>";

$tabelas = ['usuarios', 'alunos', 'professores', 'responsaveis', 'secretarios', 'tesoureiros'];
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
        
        // Verificar se a coluna CPF existe
        $check_column = $pdo->query("SHOW COLUMNS FROM $tabela LIKE 'cpf'");
        if ($check_column->rowCount() == 0) {
            echo "<p style='color: orange;'>⚠️ Coluna 'cpf' não existe na tabela '$tabela'. Pulando...</p>";
            continue;
        }
        
        // Verificar se já existe constraint UNIQUE no CPF
        $check_unique = $pdo->query("SHOW INDEXES FROM $tabela WHERE Column_name = 'cpf' AND Non_unique = 0");
        
        if ($check_unique->rowCount() > 0) {
            echo "<p style='color: green;'>✅ CPF já é UNIQUE na tabela '$tabela'.</p>";
            $ja_existe++;
        } else {
            // Adicionar constraint UNIQUE
            try {
                $pdo->exec("ALTER TABLE $tabela ADD UNIQUE KEY `cpf` (`cpf`)");
                echo "<p style='color: green; font-weight: bold;'>✅ UNIQUE adicionado ao CPF na tabela '$tabela'!</p>";
                $sucesso++;
            } catch (PDOException $e) {
                // Se der erro por CPFs duplicados, mostrar quais são
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    echo "<p style='color: red;'>❌ ERRO: Existem CPFs duplicados na tabela '$tabela'!</p>";
                    
                    // Encontrar CPFs duplicados
                    $duplicados = $pdo->query("SELECT cpf, COUNT(*) as total FROM $tabela GROUP BY cpf HAVING total > 1");
                    $cpfs_dup = $duplicados->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($cpfs_dup) > 0) {
                        echo "<p style='color: red;'><strong>CPFs duplicados encontrados:</strong></p>";
                        echo "<table border='1' cellpadding='5' cellspacing='0' style='margin: 10px 0;'>";
                        echo "<thead><tr><th>CPF</th><th>Quantidade</th></tr></thead><tbody>";
                        foreach ($cpfs_dup as $dup) {
                            echo "<tr><td>" . $dup['cpf'] . "</td><td>" . $dup['total'] . "</td></tr>";
                        }
                        echo "</tbody></table>";
                        echo "<p style='color: orange;'>⚠️ <strong>AÇÃO NECESSÁRIA:</strong> Remova ou corrija os CPFs duplicados manualmente antes de adicionar a constraint UNIQUE.</p>";
                    }
                    $erro++;
                } else {
                    echo "<p style='color: red;'>❌ ERRO: " . $e->getMessage() . "</p>";
                    $erro++;
                }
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
echo "<tr><td style='padding: 10px;'><strong>✅ UNIQUE adicionado com sucesso:</strong></td><td style='text-align: right; font-size: 24px; color: green;'><strong>$sucesso</strong></td></tr>";
echo "<tr><td style='padding: 10px;'><strong>✓ Já era UNIQUE:</strong></td><td style='text-align: right; font-size: 24px; color: blue;'><strong>$ja_existe</strong></td></tr>";
echo "<tr><td style='padding: 10px;'><strong>❌ Erros encontrados:</strong></td><td style='text-align: right; font-size: 24px; color: red;'><strong>$erro</strong></td></tr>";
echo "</table>";
echo "</div>";

if ($erro == 0) {
    echo "<div style='background: #d4edda; color: #155724; padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center;'>";
    echo "<h2>✅ SUCESSO TOTAL!</h2>";
    echo "<p style='font-size: 18px;'>Todas as tabelas com CPF agora têm a constraint UNIQUE configurada corretamente!</p>";
    echo "</div>";
} else {
    echo "<div style='background: #fff3cd; color: #856404; padding: 20px; border-radius: 10px; margin-top: 20px; text-align: center;'>";
    echo "<h2>⚠️ ATENÇÃO!</h2>";
    echo "<p style='font-size: 18px;'>Alguns erros foram encontrados. Verifique os CPFs duplicados acima e corrija-os manualmente.</p>";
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
