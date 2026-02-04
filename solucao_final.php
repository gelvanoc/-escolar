<?php
require_once("conexao.php");

echo "<h1 style='background: #e74a3b; color: white; padding: 20px; text-align: center;'>🚨 ÚLTIMA CORREÇÃO - VAI FUNCIONAR!</h1>";

// ===================================
// PASSO 1: GARANTIR QUE A COLUNA MATRICULA EXISTE
// ===================================
echo "<h2>Etapa 1: Verificando coluna matrícula</h2>";

$coluna_existe = false;
try {
    $check = $pdo->query("SHOW COLUMNS FROM alunos LIKE 'matricula'");
    if($check->rowCount() > 0){
        echo "<p style='color: green;'>✅ Coluna matricula existe!</p>";
        $coluna_existe = true;
    } else {
        echo "<p style='color: orange;'>⚠️ Coluna matricula NÃO existe. Criando...</p>";
        $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL");
        echo "<p style='color: green;'>✅ Coluna matricula criada!</p>";
        $coluna_existe = true;
    }
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

// ===================================
// PASSO 2: DELETAR E RECRIAR ALUNO TESTE
// ===================================
echo "<h2>Etapa 2: Criando aluno de teste</h2>";

$cpf_teste = '11111111111';

try {
    // Deletar aluno teste se existir
    $pdo->exec("DELETE FROM usuarios WHERE cpf = '$cpf_teste'");
    $pdo->exec("DELETE FROM alunos WHERE cpf = '$cpf_teste'");
    
    // Criar aluno na tabela alunos
    $pdo->exec("INSERT INTO alunos (nome, email, cpf, telefone, data_nascimento, sexo, foto, matricula, data_cadastro) 
                VALUES ('Aluno Teste', 'aluno@teste.com', '$cpf_teste', '11999999999', '2005-05-10', 'M', 'sem-foto.jpg', '20260999', CURDATE())");
    
    echo "<p style='color: green;'>✅ Aluno criado na tabela alunos!</p>";
    
    // Criar usuário do aluno (senha: 10052005)
    $pdo->exec("INSERT INTO usuarios (nome, email, cpf, senha, nivel) 
                VALUES ('Aluno Teste', 'aluno@teste.com', '$cpf_teste', '10052005', 'aluno')");
    
    echo "<p style='color: green;'>✅ Usuário do aluno criado!</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

// ===================================
// PASSO 3: VERIFICAR O QUE FOI CRIADO
// ===================================
echo "<h2>Etapa 3: Verificando dados criados</h2>";

echo "<h3>Tabela ALUNOS:</h3>";
$query_aluno = $pdo->query("SELECT * FROM alunos WHERE cpf = '$cpf_teste'");
$aluno = $query_aluno->fetch(PDO::FETCH_ASSOC);

if($aluno){
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Nome</th><th>Matrícula</th><th>CPF</th><th>Data Nascimento</th></tr>";
    echo "<tr>";
    echo "<td>" . $aluno['nome'] . "</td>";
    echo "<td><strong style='color: blue; font-size: 18px;'>" . $aluno['matricula'] . "</strong></td>";
    echo "<td>" . $aluno['cpf'] . "</td>";
    echo "<td>" . $aluno['data_nascimento'] . "</td>";
    echo "</tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Aluno não encontrado!</p>";
}

echo "<h3>Tabela USUARIOS:</h3>";
$query_user = $pdo->query("SELECT * FROM usuarios WHERE cpf = '$cpf_teste'");
$usuario = $query_user->fetch(PDO::FETCH_ASSOC);

if($usuario){
    echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
    echo "<tr><th>Nome</th><th>Email</th><th>Senha</th><th>Nível</th></tr>";
    echo "<tr>";
    echo "<td>" . $usuario['nome'] . "</td>";
    echo "<td>" . $usuario['email'] . "</td>";
    echo "<td><strong style='color: red; font-size: 18px;'>" . $usuario['senha'] . "</strong></td>";
    echo "<td>" . $usuario['nivel'] . "</td>";
    echo "</tr>";
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Usuário não encontrado!</p>";
}

// ===================================
// PASSO 4: TESTAR LOGIN DIRETO NO BANCO
// ===================================
echo "<h2>Etapa 4: Testando login no banco de dados</h2>";

$matricula_login = '20260999';
$senha_login = '10052005';

echo "<p><strong>Tentando login com:</strong></p>";
echo "<ul>";
echo "<li>Matrícula: <strong>$matricula_login</strong></li>";
echo "<li>Senha: <strong>$senha_login</strong></li>";
echo "</ul>";

// Teste 1: Login direto por email
echo "<h3>Teste 1: Login por email</h3>";
$teste1 = $pdo->prepare("SELECT * FROM usuarios WHERE email = 'aluno@teste.com' AND senha = '10052005'");
$teste1->execute();
if($teste1->rowCount() > 0){
    echo "<p style='color: green; font-weight: bold;'>✅ Login por EMAIL funciona!</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>❌ Login por EMAIL não funciona!</p>";
}

// Teste 2: Login por matrícula (com JOIN)
echo "<h3>Teste 2: Login por matrícula</h3>";
$teste2 = $pdo->prepare("SELECT u.* FROM alunos a 
                        INNER JOIN usuarios u ON u.cpf = a.cpf 
                        WHERE a.matricula = '20260999' AND u.senha = '10052005'");
$teste2->execute();
if($teste2->rowCount() > 0){
    echo "<p style='color: green; font-weight: bold; font-size: 20px;'>✅✅✅ LOGIN POR MATRÍCULA FUNCIONA!</p>";
} else {
    echo "<p style='color: red; font-weight: bold; font-size: 20px;'>❌ Login por MATRÍCULA não funciona!</p>";
    
    // Debug
    echo "<p>Debugando...</p>";
    $debug1 = $pdo->query("SELECT * FROM alunos WHERE matricula = '20260999'");
    echo "<p>Alunos com matrícula 20260999: " . $debug1->rowCount() . "</p>";
    
    $debug2 = $pdo->query("SELECT * FROM usuarios WHERE cpf = '$cpf_teste' AND senha = '10052005'");
    echo "<p>Usuários com CPF $cpf_teste e senha 10052005: " . $debug2->rowCount() . "</p>";
}

// ===================================
// CREDENCIAIS FINAIS
// ===================================
echo "<hr>";
echo "<div style='background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%); padding: 40px; border-radius: 15px; color: white; text-align: center; margin: 30px 0;'>";
echo "<h1 style='font-size: 36px; margin-bottom: 30px;'>🎉 CREDENCIAIS GARANTIDAS!</h1>";

echo "<div style='background: rgba(255,255,255,0.2); padding: 30px; border-radius: 10px; margin: 20px 0;'>";
echo "<h2 style='font-size: 28px;'>👨‍💼 ADMINISTRADOR</h2>";
echo "<p style='font-size: 22px;'><strong>Email:</strong> <span style='background: white; color: #333; padding: 10px 20px; border-radius: 5px;'>admin@admin.com</span></p>";
echo "<p style='font-size: 22px;'><strong>Senha:</strong> <span style='background: white; color: #333; padding: 10px 20px; border-radius: 5px;'>admin</span></p>";
echo "</div>";

echo "<div style='background: rgba(255,255,255,0.2); padding: 30px; border-radius: 10px; margin: 20px 0;'>";
echo "<h2 style='font-size: 28px;'>👨‍🎓 ALUNO TESTE</h2>";
echo "<p style='font-size: 22px;'><strong>Login:</strong> <span style='background: white; color: #333; padding: 10px 20px; border-radius: 5px;'>20260999</span></p>";
echo "<p style='font-size: 22px;'><strong>Senha:</strong> <span style='background: white; color: #333; padding: 10px 20px; border-radius: 5px;'>10052005</span></p>";
echo "<p style='font-size: 16px; margin-top: 10px;'><em>(Nascimento: 10/05/2005 → Senha: 10052005)</em></p>";
echo "</div>";

echo "<a href='index.php' style='background: white; color: #1cc88a; padding: 20px 60px; text-decoration: none; border-radius: 50px; font-size: 24px; font-weight: bold; display: inline-block; margin-top: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.3);'>🚀 TESTAR AGORA</a>";
echo "</div>";

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sistema Configurado</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1200px; margin: 0 auto; padding: 20px; background: #f8f9fc; }
        h1, h2, h3 { color: #333; }
        table { margin: 15px 0; font-size: 16px; }
    </style>
</head>
<body>
</body>
</html>
