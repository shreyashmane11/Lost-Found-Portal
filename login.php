<?php

include "db.php";

header("Content-Type: application/json");

$data=json_decode(file_get_contents("php://input"),true);

$email=$data['email'];

$password=$data['password'];

$sql="SELECT * FROM users WHERE email=?";

$stmt=$conn->prepare($sql);

$stmt->bind_param("s",$email);

$stmt->execute();

$result=$stmt->get_result();

if($result->num_rows>0){

$user=$result->fetch_assoc();

if(password_verify($password,$user['password'])){

echo json_encode([
"success"=>true,
"user"=>$user
]);

}else{

echo json_encode([
"success"=>false,
"message"=>"Wrong Password"
]);

}

}else{

echo json_encode([
"success"=>false,
"message"=>"User Not Found"
]);

}

$stmt->close();

$conn->close();

?>