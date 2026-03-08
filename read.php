<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Transaction List</title>
</head>
<body>

<h2>Transaction List</h2>
<a href="index.php">Add New</a>

<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Item</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
        <th>Action</th>
    </tr>

    <?php if (empty($rows)): ?>
    <tr>
        <td colspan="6">No records found.</td>
    </tr>
    <?php else: ?>
    <?php foreach ($rows as $row): ?>
    <tr>
        <td><?= htmlspecialchars($row['id']) ?></td>
        <td><?= htmlspecialchars($row['item']) ?></td>
        <td><?= number_format($row['price'], 2) ?></td>
        <td><?= htmlspecialchars($row['qty']) ?></td>
        <td><?= number_format($row['total'], 2) ?></td>
        <td>
            <a href="update.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>"
               onclick="return confirm('Delete this record?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
