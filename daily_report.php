<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}
include "config/db.php";

$where="";

if(isset($_GET['from']) && isset($_GET['to'])){

$from=$_GET['from'];
$to=$_GET['to'];

$where="WHERE DATE(date) BETWEEN '$from' AND '$to'";

}

$data=$conn->query("
SELECT * FROM violations
$where
ORDER BY date DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Daily Violations</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h3>Violation Report</h3>
<form method="GET" class="mb-3">

<label>From:</label>

<input type="date" name="from">

<label>To:</label>

<input type="date" name="to">

<button class="btn btn-primary">Filter</button>

</form>
<table class="table table-bordered">

<tr>
<th>Image</th>
<th>Name</th>
<th>Roll</th>
<th>Violation</th>
<th>Remarks</th>
<th>Date</th>
</tr>

<?php

while($row=$data->fetch_assoc()){

echo "<tr>";

echo "<td><img src='".$row['id_card_image']."' width='80'></td>";

echo "<td>".$row['name']."</td>";

echo "<td>".$row['student_id']."</td>";

echo "<td>".$row['violation_type']."</td>";
echo "<td>".$row['remarks']."</td>";
echo "<td>".$row['date']."</td>";

echo "</tr>";

}

?>

</table>

</div>
<a href="landing.php" class="btn btn-secondary">
⬅ Back
</a>
</body>
</html>