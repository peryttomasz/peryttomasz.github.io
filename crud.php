<?php
require 'db.php';

$komunikat = "";
$edycja = null;

if (isset($_GET['usun'])) {
    $id = (int)$_GET['usun'];
    $stmt = $conn->prepare("DELETE FROM uzytkownicy WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: crud.php");
    exit();
}

if (isset($_POST['dodaj'])) {
    $login = trim($_POST['login']);
    $imie = trim($_POST['imie']);
    $nazwisko = trim($_POST['nazwisko']);
    $wiek = (int)$_POST['wiek'];
    $haslo = $_POST['haslo'];

    $sol = bin2hex(random_bytes(16));
    $hash = hash('sha256', $haslo . $sol);

    try {
        $stmt = $conn->prepare("INSERT INTO uzytkownicy (login, imie, nazwisko, wiek, sol, haslo_hash) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssiss", $login, $imie, $nazwisko, $wiek, $sol, $hash);
        $stmt->execute();
        header("Location: crud.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        $komunikat = "Taki login już istnieje w bazie!";
    }
}

if (isset($_POST['zapisz'])) {
    $id = (int)$_POST['id'];
    $login = trim($_POST['login']);
    $imie = trim($_POST['imie']);
    $nazwisko = trim($_POST['nazwisko']);
    $wiek = (int)$_POST['wiek'];
    $haslo = $_POST['haslo'];

    try {
        if ($haslo !== "") {
            $sol = bin2hex(random_bytes(16));
            $hash = hash('sha256', $haslo . $sol);
            $stmt = $conn->prepare("UPDATE uzytkownicy SET login=?, imie=?, nazwisko=?, wiek=?, sol=?, haslo_hash=? WHERE id=?");
            $stmt->bind_param("sssissi", $login, $imie, $nazwisko, $wiek, $sol, $hash, $id);
        } else {
            $stmt = $conn->prepare("UPDATE uzytkownicy SET login=?, imie=?, nazwisko=?, wiek=? WHERE id=?");
            $stmt->bind_param("sssii", $login, $imie, $nazwisko, $wiek, $id);
        }
        $stmt->execute();
        header("Location: crud.php");
        exit();
    } catch (mysqli_sql_exception $e) {
        $komunikat = "Taki login już istnieje w bazie!";
    }
}

if (isset($_GET['edytuj'])) {
    $id = (int)$_GET['edytuj'];
    $stmt = $conn->prepare("SELECT id, login, imie, nazwisko, wiek FROM uzytkownicy WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $edycja = $stmt->get_result()->fetch_assoc();
}

$wynik = $conn->query("SELECT id, login, imie, nazwisko, wiek FROM uzytkownicy ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>CRUD - Użytkownicy</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?php echo $edycja ? "Edytuj osobę" : "Dodaj nową osobę"; ?></h1>

    <?php if ($komunikat !== "") echo "<p style='color:red;'>$komunikat</p>"; ?>

    <form method="POST" action="crud.php">
        <?php if ($edycja): ?>
            <input type="hidden" name="id" value="<?php echo $edycja['id']; ?>">
        <?php endif; ?>

        <label>Login:</label>
        <input type="text" name="login" required value="<?php echo $edycja ? htmlspecialchars($edycja['login']) : ''; ?>"><br>

        <label>Imię:</label>
        <input type="text" name="imie" required value="<?php echo $edycja ? htmlspecialchars($edycja['imie']) : ''; ?>"><br>

        <label>Nazwisko:</label>
        <input type="text" name="nazwisko" required value="<?php echo $edycja ? htmlspecialchars($edycja['nazwisko']) : ''; ?>"><br>

        <label>Wiek:</label>
        <input type="number" name="wiek" required value="<?php echo $edycja ? htmlspecialchars($edycja['wiek']) : ''; ?>"><br>

        <label>Hasło:</label>
        <input type="password" name="haslo" <?php echo $edycja ? 'placeholder="Zostaw puste, aby nie zmieniać"' : 'required'; ?>><br>

        <?php if ($edycja): ?>
            <button type="submit" name="zapisz">Zapisz zmiany</button>
            <a href="crud.php">Anuluj</a>
        <?php else: ?>
            <button type="submit" name="dodaj">Dodaj do bazy</button>
        <?php endif; ?>
    </form>

    <hr>

    <h2>Lista osób</h2>
    <table border="1" cellpadding="6">
        <tr>
            <th>ID</th>
            <th>Login</th>
            <th>Imię</th>
            <th>Nazwisko</th>
            <th>Wiek</th>
            <th>Akcje</th>
        </tr>
        <?php while ($row = $wynik->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['login']); ?></td>
            <td><?php echo htmlspecialchars($row['imie']); ?></td>
            <td><?php echo htmlspecialchars($row['nazwisko']); ?></td>
            <td><?php echo $row['wiek']; ?></td>
            <td>
                <a href="crud.php?edytuj=<?php echo $row['id']; ?>">Edytuj</a> |
                <a href="crud.php?usun=<?php echo $row['id']; ?>" onclick="return confirm('Na pewno usunąć?')">Usuń</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <p><a href="login.php">Przejdź do logowania</a></p>
</body>
</html>
