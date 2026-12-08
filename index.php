<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Lista de Usuários</h1>

    <form method="POST" action="salvar.php">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>
        <button type="submit">Adicionar</button>
    </form>

    <ul>
        <?php
            require_once 'Usuario.php';

            $usuarios = Usuario::listarTodos();

            foreach ($usuarios as $usuario) {
                echo "<li>{$usuario->getNome()}</li>";
            }
        ?>
    </ul>
</body>
</html>