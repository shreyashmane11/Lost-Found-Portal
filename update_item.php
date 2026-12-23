<?php

include "db.php";

header("Content-Type: application/json");

$data=json_decode(file_get_contents("php://input"),true);

$id=$data['id'];
$type=$data['type'];
$title=$data['title'];
$description=$data['description'];
$location=$data['location'];
$item_date=$data['item_date'];
$contact=$data['contact'];

$sql="UPDATE items
SET
type=?,
title=?,
description=?,
location=?,
item_date=?,
contact=?
WHERE id=?";

$stmt=$conn->prepare($sql);

$stmt->bind_param(
"ssssssi",
$type,
$title,
$description,
$location,
$item_date,
$contact,
$id
);

if($stmt->execute()){

echo json_encode([
"success"=>true
]);

}else{

echo json_encode([
"success"=>false
]);

}

$stmt->close();

$conn->close();

?>