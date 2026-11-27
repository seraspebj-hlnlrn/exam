<?php
include 'db.php';

$sql = "SELECT * FROM supplies ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Office Supplies Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Office Supplies Manager</h1>

    <a href="add.php" class="button">Add New Supply</a>

    <h2>List of Supplies</h2>

    <table>
        <tr>
         
            <th>Name</th>
            <th>Quantity</th>
            <th>Category</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
           

            <td><?php echo htmlspecialchars($row['name']); ?></td>

            <td><?php echo $row['quantity']; ?></td>

            <td><?php echo htmlspecialchars($row['category']); ?></td>

            <td>
                <?php
                if ($row['quantity'] == 0) {
                    echo "<span style='color:red; font-weight:bold;'>NO STOCK</span>";

		} elseif ($row['quantity'] <= 5) {
                    echo "<span style='color:red; font-weight:bold;'>LOW STOCK</span>"; 

                } else {
                    echo "<span style='color:green;'>In Stock</span>";
                }
                ?>
            </td>

            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |

                <a href="delete.php?id=<?php echo $row['id']; ?>"
                   onclick="return confirm('Are you sure?')">
                   Delete
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>