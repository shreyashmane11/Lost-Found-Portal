<?php
include "db.php";

$sql = "SELECT * FROM items ORDER BY id DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<div>";
    echo "<h3>" . $row['item_name'] . "</h3>";
    echo "<p>" . $row['description'] . "</p>";
    echo "</div>";
}

$conn->close();
?>