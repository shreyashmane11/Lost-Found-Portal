<?php
include "db.php";

$item_name = $_POST['item_name'];
$description = $_POST['description'];

$sql = "INSERT INTO items (item_name, description)
VALUES ('$item_name', '$description')";

if ($conn->query($sql) === TRUE) {
    echo "Item added successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>