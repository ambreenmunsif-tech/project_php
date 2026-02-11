<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <label for="anno">Anno di nascita:</label>
        <input type="number" id="anno" name="anno" required>

        <button type="submit">Invia</button>
    </form>
</body>

</html>

<?php
if (isset($_GET["nome"]) && isset($_GET["anno"])) {
    $nome = $_GET["nome"];
    $anno = $_GET["anno"];
    $anno_attuale = date("Y");

    echo "Ciao " . htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') . " nato nel " . htmlspecialchars($anno, ENT_QUOTES, 'UTF-8');
}

?>