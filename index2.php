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
        $valor = $_POST['codigo_barras'];
        $valorCpf = $_POST['preco'];
        $valorDescricao = $_POST['descricao'];

    // Aqui você pode adicionar validação para os campos, se necessário
 
        
        $sql = "INSERT INTO produto(codigo_barras, preco, descricao) VALUES (?, ?, ?)";
        $smtm = $conexao->prepare($sql);
        $smtm->execute([$valor, $valorCpf, $valorDescricao]);
    }
    // Listar os produtos cadastrados
    $sqlListagem = "SELECT * FROM produto";
    $resultado = $conexao->query($sqlListagem);
    $produtos = $resultado->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>
<body>
    <h1>Cadastrar Produtos</h1>
    <form method="post" action="">
        <label for="codigo_barras">codigo de barras:</label>
        <input type="text" name="codigo_barras" id="codigo_barras" required>
        <br><br>
        <label for="preco">preco:</label>
        <input type="text" name="preco" id="preco" required>
        <br><br>
        <label for="descricao">descricao:</label>
        <input type="text" name="descricao" id="descricao" required>
        <br><br>
        <button type="submit">Salvar</button>
    </form>
    <table>
        <tr>
        <th>ID</th>    
        <th>Código de Barras</th>
            <th>Preço</th>
            <th>Descrição</th>
        </tr>
        <?php foreach ($produtos as $produto): ?>
        <tr>
            <td><?= $produto['id'] ?></td>
            <td><?= $produto['codigo_barras'] ?></td>
            <td><?= $produto['preco'] ?></td>
            <td><?= $produto['descricao'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>