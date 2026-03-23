<?php
session_start();
include "config/db.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

/* SIMPLE LOGIN (NO ENCRYPTION) */

$sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = $conn->query($sql);

if($result->num_rows > 0){

$_SESSION['admin'] = $username;

header("Location: admin_dashboard.php");
exit();

}else{

$error = "Invalid Username or Password";

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5" style="max-width:400px;">

<div class="card shadow p-4">

<h3 class="text-center mb-4">Admin Login</h3>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button type="submit" name="login" class="btn btn-primary w-100">
Login
</button>

</form>

<br>

<button onclick="history.back()" class="btn btn-secondary">
⬅ Back
</button>

<?php
if(isset($error)){
echo "<p class='text-danger text-center mt-3'>$error</p>";
}
?>

</div>

</div>

</body>
</html>