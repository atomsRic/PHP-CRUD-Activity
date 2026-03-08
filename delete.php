<?php
require 'db.php';
require 'functions.php';

$id = intval($_GET['id']);

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);

redirectTo("read.php");
?>
