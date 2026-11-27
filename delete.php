<?php
include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM supplies WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    echo "Error deleting supply.";
}

?>