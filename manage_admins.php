<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include "config/db.php";

/* ADD ADMIN */
if(isset($_POST['add_admin'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO admins(username,password) VALUES('$username','$password')");
}

/* DELETE ADMIN */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM admins WHERE id=$id");
}

/* FETCH ADMINS */
$result = $conn->query("SELECT * FROM admins");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Admins</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<h3>Manage Admins</h3>

<!-- ADD ADMIN FORM -->
<form method="POST" class="row g-3 mb-4">
<div class="col-md-4">
<input type="text" name="username" class="form-control" placeholder="Username" required>
</div>

<div class="col-md-4">
<input type="password" name="password" class="form-control" placeholder="Password" required>
</div>

<div class="col-md-4">
<button name="add_admin" class="btn btn-success">Add Admin</button>
</div>
</form>

<!-- ADMIN LIST -->
<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Username</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['username']; ?></td>

<td>
<a href="?delete=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Delete admin?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

<a href="admin_dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>