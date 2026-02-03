<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>PHP Exercise 1</title>
</head>

<body>

    <form method="POST" action="">
        <input type="text" name="nome" id="Nome" required>
        <input type="text" name="cognome" id="Cognome" required>
        <button type="submit">Invia</button>
    </form>

    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $nome = $_POST['nome'];
        $cognome = $_POST['cognome'];

        if (!empty($nome) && !empty($cognome)) {

            $nome_caps = strtoupper($nome);
            $cognome_caps = strtoupper($cognome);

            echo "<h2>Ciao $nome_caps $cognome_caps</h2>";
        } else {
            echo "<p style='color:red;'>Per favore, compila tutti i campi.</p>";
        }
    }
    ?>

</body>

</html>