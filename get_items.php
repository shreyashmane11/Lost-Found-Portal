<?php

include "db.php";

header("Content-Type: application/json");

$sql="SELECT * FROM items ORDER BY posted_at DESC";

$result=$conn->query($sql);

$items=[];

while($row=$result->fetch_assoc()){

$items[]=$row;

}

echo json_encode($items);

$conn->close();

?>