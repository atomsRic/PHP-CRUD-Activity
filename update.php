<?php
require 'db.php';
require 'functions.php';

$id = intval($_GET['id']);

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    redirectTo("read.php");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    // Validate inputs
    if (!validateNumber($price)) {
        $errors[] = "Price must be a non-negative number.";
    }
    if (!validateNumber($qty)) {
        $errors[] = "Quantity must be a non-negative number.";
    }

    if (empty($errors)) {
        // Recompute total using our function
        $total = computeTotal($price, $qty);

        $sql = "UPDATE transactions
                SET item=:item, price=:price, qty=:qty, total=:total
                WHERE id=:id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':item'  => $item,
            ':price' => $price,
            ':qty'   => $qty,
            ':total' => $total,
            ':id'    => $id
        ]);

        redirectTo("read.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Transaction</title>
</head>
<body>

<h2>Edit Transaction</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="post">
    Item: <input type="text" name="item"
          value="<?= htmlspecialchars($data['item']) ?>" required><br><br>
    Price: <input type="number" step="0.01" name="price"
           value="<?= htmlspecialchars($data['price']) ?>" required><br><br>
    Qty: <input type="number" name="qty"
         value="<?= htmlspecialchars($data['qty']) ?>" required><br><br>
    <button type="submit">Update</button>
</form>

<br>
<a href="read.php">Cancel</a>

</body>
</html>
