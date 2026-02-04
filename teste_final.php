<?php
require_once("conexao.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teste de Login - Portal Escolar</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 { color: #333; text-align: center; margin-bottom: 30px; }
        .section {
            background: #f8f9fc;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-left: 5px solid #4e73df;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background: #4e73df;
            color: white;
        }
        .credencial {
            background: linear-gradient(135deg, #1cc88a 0%, #36b9cc 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin: 20px 0;
            text-align: center;
        }
        .credencial h2 {
            margin-bottom: 20px;
        }
        .info {
            background: white;
            color: #333;
            padding: 15px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 20px;
        }
        .btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: bold;
            margin: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .btn:hover {
            background: #218838;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .alert-success { background: #d4edda; border-left: 5px solid #28a745; color: #155724; }
        .alert-danger { background: #f8d7da; border-left: 5px solid #dc3545; color: #721c24; }
        .alert-warning { background: #fff3cd; border-left: 5px solid #ffc107; color: #856404; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 TESTE COMPLETO DE LOGIN</h1>
        
        <?php
        // ====================================
        // VERIFICAR E PREPARAR BANCO
        // ====================================
        echo "<div class='section'>";
        echo "<h2>📋 Preparando Sistema...</h2>";
        
        // Adicionar coluna matricula se não existir
        try {
            $pdo->exec("ALTER TABLE alunos ADD COLUMN matricula VARCHAR(20) NULL");
            echo "<div class='alert alert-success'>✅ Coluna matricula criada!</div>";
        } catch(Exception $e) {
            if(strpos($e->getMessage(), 'Duplicate') !== false){
                echo "<div class='alert alert-success'>✅ Coluna matricula já existe!</div>";
            }
        }
        
        // Criar/atualizar admin
        try {
            $check_admin = $pdo->query("SELECT * FROM usuarios WHERE email = 'admin@admin.com'");
            if($check_admin->rowCount() == 0){
                $pdo->exec("INSERT INTO usuarios (nome, email, cpf, senha, nivel) VALUES ('Admin', 'admin@admin.com', '00000000000', 'admin', 'Admin')");
                echo "<div class='alert alert-success'>✅ Admin criado!</div>";
            } else {
                $pdo->exec("UPDATE usuarios SET senha = 'admin', nivel = 'Admin' WHERE email = 'admin@admin.com'");
                echo "<div class='alert alert-success'>✅ Admin atualizado!</div>";
            }
        } catch(Exception $e) {}
        
        // Criar aluno teste
        $cpf_aluno = '99999999999';
        try {
            $pdo->exec("DELETE FROM usuarios WHERE cpf = '$cpf_aluno'");
            $pdo->exec("DELETE FROM alunos WHERE cpf = '$cpf_aluno'");
            
            $pdo->exec("INSERT INTO alunos (nome, email, cpf, telefone, data_nascimento, sexo, foto, matricula, data_cadastro) 
                       VALUES ('Maria Silva', 'maria@teste.com', '$cpf_aluno', '11988888888', '2006-08-20', 'F', 'sem-foto.jpg', '20260888', CURDATE())");
            
            $pdo->exec("INSERT INTO usuarios (nome, email, cpf, senha, nivel) 
                       VALUES ('Maria Silva', 'maria@teste.com', '$cpf_aluno', '20082006', 'aluno')");
            
            echo "<div class='alert alert-success'>✅ Aluno teste criado!</div>";
        } catch(Exception $e) {
            echo "<div class='alert alert-danger'>❌ Erro ao criar aluno: " . $e->getMessage() . "</div>";
        }
        
        echo "</div>";
        
        // ====================================
        // MOSTRAR TODOS OS USUÁRIOS
        // ====================================
        echo "<div class='section'>";
        echo "<h2>👥 Todos os Usuários Cadastrados</h2>";
        $query = $pdo->query("SELECT * FROM usuarios ORDER BY nivel");
        $usuarios = $query->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table>";
        echo "<tr><th>Nome</th><th>Email</th><th>Senha</th><th>Nível</th></tr>";
        foreach($usuarios as $u){
            echo "<tr>";
            echo "<td>" . $u['nome'] . "</td>";
            echo "<td><strong>" . $u['email'] . "</strong></td>";
            echo "<td><strong style='color: red;'>" . $u['senha'] . "</strong></td>";
            echo "<td>" . $u['nivel'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
        
        // ====================================
        // MOSTRAR TODOS OS ALUNOS
        // ====================================
        echo "<div class='section'>";
        echo "<h2>👨‍🎓 Todos os Alunos Cadastrados</h2>";
        $query_alunos = $pdo->query("SELECT * FROM alunos");
        $alunos = $query_alunos->fetchAll(PDO::FETCH_ASSOC);
        
        if(count($alunos) > 0){
            echo "<table>";
            echo "<tr><th>Nome</th><th>Matrícula</th><th>CPF</th><th>Data Nascimento</th><th>Senha (sem barras)</th></tr>";
            foreach($alunos as $a){
                $senha_calculada = date('dmY', strtotime($a['data_nascimento']));
                echo "<tr>";
                echo "<td>" . $a['nome'] . "</td>";
                echo "<td><strong style='color: blue;'>" . $a['matricula'] . "</strong></td>";
                echo "<td>" . $a['cpf'] . "</td>";
                echo "<td>" . $a['data_nascimento'] . "</td>";
                echo "<td><strong style='color: red;'>" . $senha_calculada . "</strong></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<div class='alert alert-warning'>Nenhum aluno cadastrado.</div>";
        }
        echo "</div>";
        
        // ====================================
        // CREDENCIAIS PARA USAR
        // ====================================
        ?>
        
        <div class="credencial">
            <h2>👨‍💼 LOGIN ADMINISTRADOR</h2>
            <div class="info">
                <strong>Email:</strong> admin@admin.com
            </div>
            <div class="info">
                <strong>Senha:</strong> admin
            </div>
        </div>
        
        <div class="credencial">
            <h2>👨‍🎓 LOGIN ALUNO (Maria Silva)</h2>
            <div class="info">
                <strong>Login (Matrícula):</strong> 20260888
            </div>
            <div class="info">
                <strong>Senha:</strong> 20082006
            </div>
            <div style="margin-top: 15px; font-size: 14px;">
                <em>Nascimento: 20/08/2006 → Senha: 20082006 (sem barras!)</em>
            </div>
        </div>
        
        <div style="text-align: center; margin: 40px 0;">
            <a href="index.php" class="btn">🚀 FAZER LOGIN AGORA</a>
        </div>
        
        <div class="section" style="background: #fff3cd; border-left-color: #ffc107;">
            <h3>📝 INSTRUÇÕES:</h3>
            <ol style="font-size: 16px; line-height: 2;">
                <li>Clique no botão "FAZER LOGIN AGORA" acima</li>
                <li>Para <strong>Admin</strong>: Digite <code>admin@admin.com</code> e senha <code>admin</code></li>
                <li>Para <strong>Aluno</strong>: Digite <code>20260888</code> e senha <code>20082006</code></li>
                <li>O sistema detecta automaticamente e redireciona para o painel correto!</li>
            </ol>
        </div>
        
    </div>
</body>
</html>
