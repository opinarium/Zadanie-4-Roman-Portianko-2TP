<?php
include 'config.php';

$character_id = $_GET['id'];

if (!$character_id) {
    echo "Nie podano ID postaci!";
    exit;
}

$query = $pdo->prepare("DELETE FROM characters WHERE id = ?");
$query->execute([$character_id]);

header("Location: index.php");
die();