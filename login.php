<?php
session_start();
require 'db.php';

if (isset($_SESSION['zalogowany']) && $_SESSION['zalogowany'] === true) {
    header("Location: tajna.php");
    exit();
}

$komunikat = "";

if (isset($_POST['zaloguj'])) {
    $login = trim($_POST['login']);
    $haslo = $_POST['haslo'];

    $stmt = $conn->prepare("SELECT login, sol, haslo_hash FROM uzytkownicy WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $uzytkownik = $stmt->get_result()->fetch_assoc();

    if ($uzytkownik) {
        $obliczonyHash = hash('sha256', $haslo . $uzytkownik['sol']);
        if (hash_equals($uzytkownik['haslo_hash'], $obliczonyHash)) {
            $_SESSION['zalogowany'] = true;
            $_SESSION['uzytkownik'] = $uzytkownik['login'];
            header("Location: tajna.php");
            exit();
        }
    }
    $komunikat = "Błędny login lub hasło!";
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Logowanie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Logowanie do systemu</h1>

    <?php if ($komunikat !== "") echo "<p style='color:red;'>$komunikat</p>"; ?>

    <form method="POST" action="">
        <label>Login:</label>
        <input type="text" name="login" required><br>

        <label>Hasło:</label>
        <input type="password" name="haslo" required><br>

        <button type="submit" name="zaloguj">Zaloguj się</button>
    </form>

    <p><a href="crud.php">Zarządzaj użytkownikami (CRUD)</a></p>
</body>
</html>
