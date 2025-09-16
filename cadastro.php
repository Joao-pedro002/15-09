<?php
$servername = 'localhost';
$banco = 'ctsite';
$username = 'root';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuario = $_POST['usuario'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $nome = $_POST['nome'];
    $nascimento = $_POST['nascimento'];
    $cep = $_POST['cep'];
    $numero = $_POST['numero'];

    $comando = "INSERT INTO usuarios (usuario, senha, nome, nascimento, cep, numero) VALUES (:usuario, :senha, :nome, :nascimento, :cep, :numero)";
    $sth = $conexao->prepare($comando);
    $sth->execute([
        'usuario' => $usuario,
        'senha' => $senha,
        'nome' => $nome,
        'nascimento' => $nascimento,
        'cep' => $cep,
        'numero' => $numero
    ]);

    echo "<h2>Usuário cadastrado com sucesso!</h2>";
    $conexao = null;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
</head>
<body>
    <h2>Cadastro de Usuário</h2>
    <form action="" method="post">
        <label>Usuário:</label><br>
        <input type="text" name="usuario" required><br><br>
        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>
        <label>Data de Nascimento:</label><br>
        <input type="date" name="nascimento" required><br><br>
        <label>CEP:</label><br>
        <input type="text" name="cep"><br><br>
        <label>Número:</label><br>
        <input type="text" name="numero"><br><br>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="login.php">Já tem uma conta? Faça login.</a>
</body>
</html>