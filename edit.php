
<?php
include 'db.php';

$error = "";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid supply ID.");
}

// Retrieve existing supply
$sql = "SELECT * FROM supplies WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$supply = $result->fetch_assoc();

if (!$supply) {
    die("Supply not found.");
}

// Update supply
if (isset($_POST['update'])) {

    $name = trim($_POST['name'] ?? '');
    $quantity = $_POST['quantity'] ?? '';
    $category = $_POST['category'] ?? '';

    if ($name == "" || $quantity === "" || $category == "") {
        $error = "All fields are required.";

    } elseif (!preg_match("/^[a-zA-Z\s'-]+$/", $name)) {
        $error = "Supply name must contain letters only.";

    } elseif (filter_var($quantity, FILTER_VALIDATE_INT) === false || $quantity < 0) {
        $error = "Quantity must be a valid non-negative whole number.";

    } elseif (!in_array($category, ['Paper', 'Writing', 'Equipment', 'Others'], true)) {
        $error = "Please select a valid category.";

    } else {

        $sql = "UPDATE supplies
                SET name = ?, quantity = ?, category = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sisi", $name, $quantity, $category, $id);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error = "Error updating supply.";
        }
    }
}

// Preserve entered values if validation fails
$nameValue = $_POST['name'] ?? $supply['name'];
$quantityValue = $_POST['quantity'] ?? $supply['quantity'];
$categoryValue = $_POST['category'] ?? $supply['category'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Supply</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Edit Supply</h1>

    <?php if ($error != "") { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Supply Name:</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($nameValue); ?>"
            pattern="[A-Za-z\s'-]+"
            title="Letters, spaces, apostrophes, and hyphens only."
            maxlength="100"
            required
        >

        <label>Quantity:</label>
        <input
            type="number"
            name="quantity"
            min="0"
            step="1"
            value="<?php echo htmlspecialchars((string)$quantityValue); ?>"
            required
        >

        <label>Category:</label>
        <select name="category" required>

            <option value="">Select Category</option>

            <?php
            $categories = ['Paper', 'Writing', 'Equipment', 'Others'];

            foreach ($categories as $cat) {
                $selected = ($categoryValue === $cat)
                    ? 'selected'
                    : '';

                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>

        </select>

        <button type="submit" name="update">Update Supply</button>

    </form>

    <a href="index.php">Back to List</a>

</div>

</body>
</html>
