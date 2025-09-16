<?php
session_start();
$servername = 'localhost';
$banco = 'ctsite';
$username = 'root';
$password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $usuario = $_POST['usuario'];
    $senha_digitada = $_POST['senha'];

    $comando = "SELECT id, nome, senha FROM usuarios WHERE usuario = :usuario";
    $sth = $conexao->prepare($comando);
    $sth->execute(['usuario' => $usuario]);
    $usuario_db = $sth->fetch(PDO::FETCH_ASSOC);

    if ($usuario_db && password_verify($senha_digitada, $usuario_db['senha'])) {
        $_SESSION['id_usuario'] = $usuario_db['id'];
        $_SESSION['nome_usuario'] = $usuario_db['nome'];
        header("Location: tarefas.php");
        exit();
    } else {
        echo "<h2>Usuário ou senha inválidos.</h2>";
    }

    $conexao = null;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form action="" method="post">
        <label>Usuário:</label><br>
        <input type="text" name="usuario" required><br><br>
        <label>Senha:</label><br>
        <input type="password" name="senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
    <a href="cadastro.php">Ainda não tem uma conta? Cadastre-se.</a>
</body>
</html>