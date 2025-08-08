<?php
    include 'conexao.php';
          
    $nome = $_REQUEST['nome'];
    $email = $_REQUEST['email'];
    $senha = $_REQUEST['senha'];
    $id_perfil = 2;
    $senha_md5 = md5($senha);
    try {

    $sql = "SELECT COUNT(*) FROM usuario WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $emailExiste = $stmt->fetchColumn();

    if ($emailExiste) {
        header('Location: index.php?mensagem=email_existente');
        exit;
    }

    if($id == '') {
        $sql = "INSERT INTO usuario (nome, email, senha, id_perfil) VALUES (:nome, :email, :senha, :id_perfil)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':senha', $senha_md5);
        $stmt->bindParam(':id_perfil', $id_perfil);
        $stmt->execute();
    
        header('Location:index.php?mensagem=usuario_inserido');
    } 
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage();
} 
?>