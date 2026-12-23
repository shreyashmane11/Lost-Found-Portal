<?php

include "db.php";

header("Content-Type: application/json");

$data=json_decode(file_get_contents("php://input"),true);

$id=$data['id'];

$stmt=$conn->prepare("DELETE FROM items WHERE id=?");

$stmt->bind_param("i",$id);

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