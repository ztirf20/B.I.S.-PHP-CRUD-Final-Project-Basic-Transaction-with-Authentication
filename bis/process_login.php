<?php
session_start();
require 'db.php';

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM users WHERE email=:email";

$stmt=$pdo->prepare($sql);
$stmt->execute([':email'=>$email]);

$user=$stmt->fetch();

if($user && password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];

setcookie("last_login",date("Y-m-d H:i:s"),time()+3600);

header("Location: dashboard.php");

}else{

echo "Invalid Login";

}
?>