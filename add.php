
<?php
include 'db.php';

$error = "";
$suggestion = "";

// Allowed items under each category
$validSupplies = [
    "Paper" => [
        "Bond Paper",
        "A4 Paper",
        "Colored Paper",
        "Folder"
    ],

    "Writing" => [
        "Ballpen",
        "Pencil",
        "Marker",
        "Highlighter"
    ],

    "Equipment" => [
        "Stapler",
        "Printer",
        "Scissors",
        "Puncher"
    ]
];

// Allowed categories
$categories = ["Paper", "Writing", "Equipment", "Others"];

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = trim($_POST['name'] ?? '');
    $quantityInput = trim($_POST['quantity'] ?? '');
    $category = trim($_POST['category'] ?? '');

    // 1. Check empty fields
    if ($name == "" || $quantityInput == "" || $category == "") {
        $error = "All fields are required.";
    }

    // 2. Validate item name
    elseif (!preg_match("/^[a-zA-Z0-9\s'-]+$/", $name)) {
        $error = "Item name must contain only letters, numbers, spaces, apostrophes, or hyphens.";
    }

    // 3. Validate quantity
    elseif (
        filter_var($quantityInput, FILTER_VALIDATE_INT) === false ||
        (int)$quantityInput < 0
    ) {
        $error = "Quantity must be a non-negative whole number.";
    }

    else {

        // 4. Validate selected category
        $selectedCategory = null;

        foreach ($categories as $cat) {
            if (strcasecmp($category, $cat) === 0) {
                $selectedCategory = $cat;
                break;
            }
        }

        if ($selectedCategory === null) {
            $error = "Please select a valid category.";
        }

        // 5. Automatically find the correct category
        elseif ($selectedCategory !== "Others") {

            $correctCategory = null;

            foreach ($validSupplies as $cat => $items) {

                foreach ($items as $validItem) {

                    if (strcasecmp($name, $validItem) === 0) {
                        $correctCategory = $cat;
                        break 2;
                    }

                }

            }

            // If item belongs to another category
            if ($correctCategory !== null) {

                if ($correctCategory !== $selectedCategory) {

                    $suggestion = "The item '$name' belongs to '$correctCategory', not '$selectedCategory'. It will be saved under '$correctCategory'.";

                    $selectedCategory = $correctCategory;
                }

            } else {

                // Item does not exist in any predefined category
                $suggestion = "The item '$name' does not belong to any available category. Please select Others.";

                $error = $suggestion;

            }
        }

        // 6. Save item to database
        if ($error == "") {

            $quantity = (int)$quantityInput;

            $sql = "INSERT INTO supplies (name, quantity, category)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sis", $name, $quantity, $selectedCategory);

            if ($stmt->execute()) {

                header("Location: index.php");
                exit();

            } else {

                $error = "Error adding supply. Please try again.";

            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Office Supply</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h2>Add Office Supply</h2>

    <?php if ($error != ""): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <?php if ($suggestion != "" && $error == ""): ?>
        <p style="color: green;">
            <?php echo htmlspecialchars($suggestion); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Item Name:</label>

        <input
            type="text"
            name="name"
            maxlength="100"
            placeholder="Enter item name"
            value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
            required
        >

        <label>Quantity:</label>

        <input
            type="number"
            name="quantity"
            min="0"
            step="1"
            placeholder="Enter quantity"
            value="<?php echo htmlspecialchars($_POST['quantity'] ?? ''); ?>"
            required
        >

        <label>Category:</label>

        <select name="category" required>

            <option value="">Select Category</option>

            <?php foreach ($categories as $cat): ?>

                <option
                    value="<?php echo htmlspecialchars($cat); ?>"
                    <?php
                    if (($_POST['category'] ?? '') == $cat) {
                        echo "selected";
                    }
                    ?>
                >
                    <?php echo htmlspecialchars($cat); ?>
                </option>

            <?php endforeach; ?>

        </select>

        <button type="submit">Save Supply</button>

    </form>

    <br>

    <a href="index.php">Back to Supply List</a>

</div>

</body>
</html>
