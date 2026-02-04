<?php 
require_once("conexao.php");
@session_start();

$login = $_POST['email'];
$senha = $_POST['senha'];

// ============================================
// TENTATIVA 1: Buscar por EMAIL (Admin, Professor, etc)
// ============================================
$query1 = $pdo->prepare("SELECT * FROM usuarios WHERE email = :login AND senha = :senha");
$query1->bindValue(":login", $login);
$query1->bindValue(":senha", $senha);
$query1->execute();
$res1 = $query1->fetchAll(PDO::FETCH_ASSOC);

if(count($res1) > 0){
    // Login por EMAIL funcionou
    $_SESSION['id_usuario'] = $res1[0]['id'];
    $_SESSION['nome_usuario'] = $res1[0]['nome'];
    $_SESSION['cpf_usuario'] = $res1[0]['cpf'];
    $_SESSION['nivel_usuario'] = $res1[0]['nivel'];
    
    $nivel = $res1[0]['nivel'];
    
    if($nivel == 'Admin'){
        echo "<script>window.location='painel-adm'</script>";
    } else if($nivel == 'professor'){
        echo "<script>window.location='painel-professor'</script>";
    } else if($nivel == 'secretaria'){
        echo "<script>window.location='painel-secretaria'</script>";
    } else if($nivel == 'tesoureiro'){
        echo "<script>window.location='painel-tesoureiro'</script>";
    }
    exit();
}

// ============================================
// TENTATIVA 2: Buscar por MATRÍCULA (Aluno)
// ============================================
$query2 = $pdo->prepare("
    SELECT u.id, u.nome, u.cpf, u.email, u.nivel, u.senha
    FROM alunos a
    INNER JOIN usuarios u ON u.cpf = a.cpf
    WHERE a.matricula = :matricula AND u.senha = :senha AND u.nivel = 'aluno'
");
$query2->bindValue(":matricula", $login);
$query2->bindValue(":senha", $senha);
$query2->execute();
$res2 = $query2->fetchAll(PDO::FETCH_ASSOC);

if(count($res2) > 0){
    // Login por MATRÍCULA funcionou
    $_SESSION['id_usuario'] = $res2[0]['id'];
    $_SESSION['nome_usuario'] = $res2[0]['nome'];
    $_SESSION['cpf_usuario'] = $res2[0]['cpf'];
    $_SESSION['nivel_usuario'] = $res2[0]['nivel'];
    
    echo "<script>window.location='painel-aluno'</script>";
    exit();
}

// ============================================
// NENHUM LOGIN FUNCIONOU
// ============================================
echo "<script>alert('Usuário ou Senha Incorreta!');</script>";
echo "<script>window.location='index.php';</script>";
?>
