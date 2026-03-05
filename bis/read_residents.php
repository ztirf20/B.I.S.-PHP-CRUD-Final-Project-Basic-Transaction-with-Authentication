<?php
session_start();
require 'db.php';

$stmt=$pdo->query("SELECT * FROM residents");
$residents=$stmt->fetchAll();
?>

<h2>Resident List</h2>

<a href="dashboard.php">Back</a><br><br>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Address</th>
<th>Contact</th>
<th>Action</th>
</tr>

<?php foreach($residents as $r): ?>

<tr>

<td><?= $r['id'] ?></td>
<td><?= $r['fullname'] ?></td>
<td><?= $r['age'] ?></td>
<td><?= $r['gender'] ?></td>
<td><?= $r['address'] ?></td>
<td><?= $r['contact'] ?></td>

<td>

<a href="update_resident.php?id=<?= $r['id'] ?>">Edit</a>

<a href="delete_resident.php?id=<?= $r['id'] ?>" onclick="return confirm('Delete record?')">Delete</a>

</td>

</tr>

<?php endforeach; ?>

</table>