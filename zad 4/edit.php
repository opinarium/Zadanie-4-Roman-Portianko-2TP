<?php
include 'config.php';

$character_id = $_GET['id'];

if (!$character_id) {
    echo "Nie ma takiego ID!";
    exit;
}

$query = $pdo->prepare("SELECT * FROM characters WHERE id = ?");
$query->execute([$character_id]);
$postac = $query->fetch(PDO::FETCH_ASSOC);

if (!$postac) {
    echo "Nie znaleziono postaci.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nick = $_POST['nickname'];
    $klasa = $_POST['class'];
    $sila = $_POST['strength'];
    $intel = $_POST['intelligence'];
    $zwinnosc = $_POST['agility'];
    $lvl = $_POST['level'];

    $zapytanie = $pdo->prepare("UPDATE characters SET nickname=?, class=?, strength=?, intelligence=?, agility=?, level=? WHERE id=?");
    $zapytanie->execute([$nick, $klasa, $sila, $intel, $zwinnosc, $lvl, $character_id]);

    header("Location: index.php");
    die();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edycja postaci</title>
</head>
<body>
<h1>Zmień dane postaci</h1>

<form method="POST" action="">
    Nickname: <input type="text" name="nickname" value="<?php echo htmlspecialchars($postac['nickname']); ?>" required><br><br>
    Klasa: <input type="text" name="class" value="<?php echo htmlspecialchars($postac['class']); ?>" required><br><br>
    Siła: <input type="number" name="strength" value="<?php echo $postac['strength']; ?>" required><br><br>
    Inteligencja: <input type="number" name="intelligence" value="<?php echo $postac['intelligence']; ?>" required><br><br>
    Zwinność: <input type="number" name="agility" value="<?php echo $postac['agility']; ?>" required><br><br>
    Poziom: <input type="number" name="level" value="<?php echo $postac['level']; ?>" required><br><br>

    <button type="submit">Aktualizuj</button>
</form>
</body>
</html>