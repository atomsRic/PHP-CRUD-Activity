<?php
require 'db.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    // Validate price and quantity using our function
    if (!validateNumber($price)) {
        redirectTo("index.php?error=Price+must+be+a+non-negative+number.");
    }
    if (!validateNumber($qty)) {
        redirectTo("index.php?error=Quantity+must+be+a+non-negative+number.");
    }

    // Compute total using our function
    $total = computeTotal($price, $qty);

    $sql = "INSERT INTO transactions (item, price, qty, total)
            VALUES (:item, :price, :qty, :total)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':qty'   => $qty,
        ':total' => $total
    ]);

    redirectTo("read.php");
}
?>
