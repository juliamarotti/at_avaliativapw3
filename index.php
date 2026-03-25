<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Eventos da ETEC</title>
</head>
<body>

<h3>Agenda de Eventos da ETEC</h3>

<p>
    Acesse <a href="get_eventos.php">Eventos em JSON</a>
</p>

<form action="api_post.php" method="POST">

    <label for="titulo">Título:</label><br>
    <input type="text" name="titulo" required><br><br>

    <label for="data">Data:</label><br>
    <input type="date" name="data" required><br><br>

    <label for="local">Local:</label><br>
    <input type="text" name="local" required><br><br>

    <button type="submit">Enviar</button>

</form>

</body>
</html>