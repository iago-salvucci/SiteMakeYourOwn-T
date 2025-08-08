<?php
include 'conexao.php';
        
$email = $_REQUEST['email'];
$senha = md5($_REQUEST['senha']);

$sql = "SELECT * 
        FROM usuario as u
        INNER JOIN perfil as p 
        ON u.id_perfil = p.id
        WHERE u.email = :email AND u.senha = :senha";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':senha', $senha);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_OBJ);

if ($result) {
    session_start();
    $_SESSION['nome'] = $result->nome;
    $_SESSION['email'] = $result->email;
    $_SESSION['id'] = $result->id;
    header('Location: minhaconta.php');
} else {
    header('Location: index.php?mensagem=email_incorreto');
    exit;
}
?>
