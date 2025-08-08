<?php
function exibirMensagem() {
    if (isset($_GET['mensagem'])) {
        $mensagem = $_GET['mensagem'];
        switch ($mensagem) {
            case 'usuario_inserido':
                echo "<div style='color: green; font-weight: bold;'>Usuário inserido com Sucesso.</div>";
                break;
            case 'nao_logado':
                echo "<div style='color: red; font-weight: bold;'>Usuário não está logado.</div>";
                break;
            case 'email_incorreto':
                echo "<div style='color: red; font-weight: bold;'>Email ou senha incorretos.</div>";
                break;
            case 'email_existente':
                echo "<div style='color: red; font-weight: bold;'>Email já cadastrado.</div>";
                break;
            case 'cadastro_compra':
                echo "<div style='color: red; font-weight: bold;'>Cadastre-se para comprar.</div>";
                break;
            case 'administrador':
                    echo "<div style='color: red; font-weight: bold;'>Apenas para administrador.</div>";
                    break;
            case 'administrador_compra':
                    echo "<div style='color: red; font-weight: bold;'>Apenas para clientes.</div>";
                    break;
            default:
                echo "<div style='color: red; font-weight: bold;'>Mensagem desconhecida.</div>";
        }
    }
}
?>