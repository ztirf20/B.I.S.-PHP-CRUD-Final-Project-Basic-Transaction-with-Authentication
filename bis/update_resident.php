<?php
session_start();
require 'db.php';

$id=$_GET['id'];

$stmt=$pdo->prepare("SELECT * FROM residents WHERE id=:id");
$stmt->execute([':id'=>$id]);

$data=$stmt->fetch();

if($_SERVER["REQUEST_METHOD"]=="POST"){

$fullname=$_POST['fullname'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$address=$_POST['address'];
$contact=$_POST['contact'];

$sql="UPDATE residents SET
fullname=:fullname,
age=:age,
gender=:gender,
address=:address,
contact=:contact
WHERE id=:id";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':fullname'=>$fullname,
':age'=>$age,
':gender'=>$gender,
':address'=>$address,
':contact'=>$contact,
':id'=>$id
]);

header("Location: read_residents.php");
}
?>

<h2>Edit Resident</h2>

<form method="POST">

<input type="text" name="fullname" value="<?= $data['fullname'] ?>"><br><br>

<input type="number" name="age" value="<?= $data['age'] ?>"><br><br>

<input type="text" name="gender" value="<?= $data['gender'] ?>"><br><br>

<input type="text" name="address" value="<?= $data['address'] ?>"><br><br>

<input type="text" name="contact" value="<?= $data['contact'] ?>"><br><br>

<button type="submit">Update</button>

</form>