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
        $valordtnascimento = $_POST['data_nascimento'];
        $valorsalario = $_POST['salario'];

    // Aqui você pode adicionar validação para os campos, se necessário
 
        
        $sql = "INSERT INTO funcionario(nome, data_nascimento, salario) VALUES (?, ?, ?)";
        $smtm = $conexao->prepare($sql);
        $smtm->execute([$valor, $valordtnascimento, $valorsalario]);
    }
    // Listar os funcionários cadastrados
    $sqlListagem = "SELECT * FROM funcionario";
    $resultado = $conexao->query($sqlListagem);
    $funcionarios = $resultado->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dado de informações</title>
</head>
<body>
    <h1>Cadastrar Funcionários</h1>
    <form method="post" action="">
    <label for="nome">nome:</label>
        <input type="text" name="nome" id="nome" required>
        <br><br>
    <label for="data_nascimento">data de nascimento:</label>
        <input type="text" name="data_nascimento" id="data_nascimento" required>
        <br><br>
        <label for="salario">salário:</label>
        <input type="text" name="salario" id="salario" required>
        <br><br>
        <button type="submit">Salvar</button>
    </form>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Data de Nascimento</th>
            <th>Salário</th>
            
        </tr>
        <?php foreach ($funcionarios as $funcionario): ?>
        <tr>
            <td><?= $funcionario['id'] ?></td>
            <td><?= $funcionario['nome'] ?></td>
            <td><?= $funcionario['data_nascimento'] ?></td>
            <td><?= $funcionario['salario'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>