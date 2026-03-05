<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>
<body>

<h2>Login</h2>

<form action="process_login.php" method="POST">

<input type="email" name="email" placeholder="Email" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<label>
<input type="checkbox" name="remember"> Remember Me
</label><br><br>

<button type="submit">Login</button>

</form>

<a href="register.php">Register</a>

</body>
</html>