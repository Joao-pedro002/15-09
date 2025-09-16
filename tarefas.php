<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$servername = 'localhost';
$banco = 'ctsite';
$username = 'root';
$password = '';

$conexao = new PDO("mysql:host=$servername;dbname=$banco", $username, $password);
$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Lógica para adicionar uma nova tarefa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tarefa = $_POST['tarefa'];
    $data_limite = $_POST['data_limite'];
    $id_usuario = $_SESSION['id_usuario'];

    $comando_insert = "INSERT INTO tarefas (tarefa, data_limite, id_usuario) VALUES (:tarefa, :data_limite, :id_usuario)";
    $sth_insert = $conexao->prepare($comando_insert);
    $sth_insert->execute([
        'tarefa' => $tarefa,
        'data_limite' => $data_limite,
        'id_usuario' => $id_usuario
    ]);
}

// Lógica para buscar e exibir as tarefas
$id_usuario = $_SESSION['id_usuario'];
$hoje = date('Y-m-d');
    
$comando_select = "SELECT * FROM tarefas WHERE id_usuario = :id_usuario AND data_limite <= :hoje ORDER BY data_limite ASC";
$sth_select = $conexao->prepare($comando_select);
$sth_select->execute(['id_usuario' => $id_usuario, 'hoje' => $hoje]);
$tarefas = $sth_select->fetchAll(PDO::FETCH_ASSOC);

$conexao = null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Minhas Tarefas</title>
</head>
<body>
    <h2>Olá, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?>!</h2>
    
    <h3>Adicionar Nova Tarefa</h3>
    <form action="" method="post">
        <label>Tarefa:</label><br>
        <input type="text" name="tarefa" required><br><br>
        <label>Data Limite:</label><br>
        <input type="date" name="data_limite" required><br><br>
        <button type="submit">Adicionar</button>
    </form>
    
    <hr>
    
    <h3>Suas Tarefas com data limite até hoje:</h3>
    <?php if (count($tarefas) > 0) : ?>
        <ul>
            <?php foreach ($tarefas as $tarefa) : ?>
                <li><?php echo htmlspecialchars($tarefa['tarefa']); ?> (Data Limite: <?php echo htmlspecialchars($tarefa['data_limite']); ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <p>Nenhuma tarefa pendente com data limite até hoje.</p>
    <?php endif; ?>
    
    <br>
    <a href="logout.php">Sair</a>
</body>
</html>