<?php
include 'conexao.php';
session_start();

if (!isset($_SESSION['id'])) {
    header('Location: index.php?mensagem=nao_logado');
    exit;
}
if ($_SESSION['id_perfil'] != 1) {
    header('Location: index.php?mensagem=administrador');
    exit;
}
$sql = "SELECT u.nome AS usuario, 
               h.produto_nome, 
               h.descricao, 
               h.data_compra 
        FROM historico_compras h
        JOIN usuario u ON h.usuario_id = u.id
        ORDER BY h.data_compra DESC";
$stmt = $pdo->query($sql);
$compras = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório de Compras</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    <h1>Relatório de Compras</h1>
    <p>Gerado em: <?php echo date('d/m/Y H:i'); ?></p>
    
    <table>
        <thead>
            <tr>
                <th>Usuário</th>
                <th>Produto</th>
                <th>Descrição</th>
                <th>Data da Compra</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($compras as $compra): ?>
            <tr>
                <td><?php echo htmlspecialchars($compra['usuario']); ?></td>
                <td><?php echo htmlspecialchars($compra['produto_nome']); ?></td>
                <td><?php echo htmlspecialchars($compra['descricao']); ?></td>
                <td><?php echo htmlspecialchars($compra['data_compra']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>
