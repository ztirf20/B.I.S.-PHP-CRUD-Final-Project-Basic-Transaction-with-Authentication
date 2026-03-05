<?php
session_start();
require 'db.php';

if($_SERVER["REQUEST_METHOD"]=="POST"){

$fullname=$_POST['fullname'];
$age=$_POST['age'];
$gender=$_POST['gender'];
$address=$_POST['address'];
$contact=$_POST['contact'];

$sql="INSERT INTO residents(fullname,age,gender,address,contact)
VALUES(:fullname,:age,:gender,:address,:contact)";

$stmt=$pdo->prepare($sql);

$stmt->execute([
':fullname'=>$fullname,
':age'=>$age,
':gender'=>$gender,
':address'=>$address,
':contact'=>$contact
]);

header("Location: read_residents.php");
}
?>

<h2>Add Resident</h2>

<form method="POST">

<input type="text" name="fullname" placeholder="Full Name" required><br><br>

<input type="number" name="age" placeholder="Age" required><br><br>

<select name="gender">
<option>Male</option>
<option>Female</option>
</select><br><br>

<input type="text" name="address" placeholder="Address" required><br><br>

<input type="text" name="contact" placeholder="Contact"><br><br>

<button type="submit">Save</button>

</form>
