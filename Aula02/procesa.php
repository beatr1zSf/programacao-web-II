<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $novoUsuario = [
        "id"       => $_POST['id'],
        "username" => $_POST['username'],
        "email"    => $_POST['email'],
        "password" => $_POST['password'] 
    ]

    $arquivo = 'usuarios.json';

    if (file_exists($arquivo)) {
        $dadosAtuais = json_decode(file_get_contents($arquivo), true);
    } else {
        $dadosAtuais = [];
    }

  
    $dadosAtuais[] = $novoUsuario;


    if (file_put_contents($arquivo, json_encode($dadosAtuais, JSON_PRETTY_PRINT))) {
        echo "<h3>Usuário cadastrado com sucesso!</h3>";
    } else {
        echo "<h3>Erro ao salvar usuário.</h3>";
    }

    echo "<h4>Dados Recebidos:</h4>";
    echo "<pre>";
    print_r($novoUsuario);
    echo "</pre>";
    
    echo '<a href="index.php">Voltar ao formulário</a>';
}
?>