<?php
require 'config.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php?deleted=1");
?>