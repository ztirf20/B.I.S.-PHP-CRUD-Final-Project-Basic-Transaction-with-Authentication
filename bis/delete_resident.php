<?php
session_start();
require 'db.php';

$id=$_GET['id'];

$sql="DELETE FROM residents WHERE id=:id";

$stmt=$pdo->prepare($sql);

$stmt->execute([':id'=>$id]);

header("Location: read_residents.php");
?>