<?php

include "db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$type = $data['type'];
$title = $data['title'];
$description = $data['description'];
$location = $data['location'];
$item_date = $data['item_date'];
$contact = $data['contact'];

$sql = "INSERT INTO items(type,title,description,location,item_date,contact)
VALUES(?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
"ssssss",
$type,
$title,
$description,
$location,
$item_date,
$contact
);

if($stmt->execute()){

echo json_encode([
"success"=>true,
"message"=>"Item Added Successfully"
]);

}else{

echo json_encode([
"success"=>false
]);

}

$stmt->close();

$conn->close();

?>