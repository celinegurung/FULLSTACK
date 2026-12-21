
<?php
require 'connect.php';

// Get all products
$stmt = $pdo->query(
    'SELECT * FROM Product ORDER BY ProductID'
);

$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Products</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        a {
            margin-right: 8px;
        }

        .add-button {
            display: inline-block;
            background-color: green;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Products</h1>

    <p>
        <a href="add.php" class="add-button">Add product</a>
    </p>

    <table>
        <tr>
            <th>Product ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($products as $row): ?>

            <tr>
                <td>
                    <?= htmlspecialchars($row['ProductID']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['ProductName']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($row['Price']) ?>
                </td>

                <td>
                    <a href="edit.php?id=<?= urlencode($row['ProductID']) ?>">
                        Edit
                    </a>

                    |

                    <a href="delete.php?id=<?= urlencode($row['ProductID']) ?>">
                        Delete
                    </a>
                </td>
            </tr>

        <?php endforeach; ?>

    </table>

</body>
</html>
