<?php

$host = 'localhost'; 
$porta = '5432';
$database = 'projeto';
$usuario = 'postgres';
$senha = 'postgres';

$dsn = "pgsql:host=$host;port=$porta;dbname=$database";

    $conexao = new PDO($dsn, $usuario, $senha);
// Verificar se o formulário foi enviado

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $valor = $_POST['nome'];
        $valorCpf = $_POST['cpf'];
        
        // Aqui você pode adicionar validação para o CPF, se necessário
 
        
        $sql = "INSERT INTO visitantes(nome, cpf) VALUES (?, ?)";
        $smtm = $conexao->prepare($sql);
        $smtm->execute([$valor, $valorCpf]);
    }
    // Listar os visitantes cadastrados
$sqlListagem = "SELECT * FROM visitantes";
$resultado = $conexao->query($sqlListagem);
$visitantes = $resultado->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Visitantes</title>
</head>
<body>
    <h1>Cadastrar Visitante</h1>
    <form method="post" action="">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" id="nome" required>
        <br><br>
        <label for="cpf">CPF:</label>
        <input type="text" name="cpf" id="cpf" pattern="\d{11}" title="CPF deve ter 11 dígitos" required>
        <br><br>
        <button type="submit">Salvar</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>CPF</th>
        </tr>
        <?php foreach ($visitantes as $visitante): ?>
        <tr>
            <td><?= $visitante['id'] ?></td>
            <td><?= $visitante['nome'] ?></td>
            <td><?= $visitante['cpf'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>