<?php
require 'db.php';

$fullname=$_POST['fullname'];
$email=$_POST['email'];
$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

$sql="INSERT INTO users(fullname,email,password)
VALUES(:fullname,:email,:password)";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':fullname'=>$fullname,
':email'=>$email,
':password'=>$password
]);

header("Location: login.php");
?>