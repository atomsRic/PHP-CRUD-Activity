<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Transaction</title>
</head>
<body>

<h2>Add Transaction</h2>

<?php if (!empty($_GET['error'])): ?>
    <p style="color:red;"><?= htmlspecialchars($_GET['error']) ?></p>
<?php endif; ?>

<form method="post" action="create.php">
    Item: <input type="text" name="item" required><br><br>
    Price: <input type="number" step="0.01" name="price" required><br><br>
    Quantity: <input type="number" name="qty" required><br><br>
    <button type="submit">Save</button>
</form>

<br>
<a href="read.php">View Transactions</a>

</body>
</html>
