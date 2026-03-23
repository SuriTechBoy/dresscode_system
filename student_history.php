<?php
include "config/db.php";

$roll = isset($_GET['roll']) ? $_GET['roll'] : '';
$student = $conn->query("SELECT * FROM students WHERE student_id='$roll'")->fetch_assoc();

$history = $conn->query("SELECT * FROM violations WHERE student_id='$roll' ORDER BY date DESC");
?>

<!DOCTYPE html>
<html>

<head>
<title>Student History</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="text-center">Student Violation History</h3>

<hr>

<h5>Student Name: <?php echo $student['name']; ?></h5>

<p><b>Roll No:</b> <?php echo $student['student_id']; ?></p>
<p><b>Department:</b> <?php echo $student['department']; ?></p>

<hr>

<h4>Violation History</h4>

<table class="table table-bordered">

<thead>
<tr>
<th>Date</th>
<th>Violation</th>
<th>ID Image</th>
</tr>
</thead>

<tbody>

<?php

while($row = $history->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['date']."</td>";

echo "<td>".$row['violation_type']."</td>";

echo "<td>";

if($row['id_card_image']){
echo "<img src='".$row['id_card_image']."' width='120'>";
}

echo "</td>";

echo "</tr>";

}

?>

</tbody>

</table>

<a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>

</div>

</div>
<br>

<button onclick="history.back()" class="btn btn-secondary">
⬅ Back
</button>
</body>

</html>