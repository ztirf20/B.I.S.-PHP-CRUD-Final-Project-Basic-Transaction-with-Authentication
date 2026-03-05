<?php
session_start();

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}
?>

<h2>Barangay Information System</h2>

<a href="create_resident.php">Add Resident</a><br><br>

<a href="read_residents.php">View Residents</a><br><br>

<a href="logout.php">Logout</a>

<?php
if(isset($_COOKIE['last_login'])){
echo "<p>Last Login: ".$_COOKIE['last_login']."</p>";
}
?>