<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

$admin_name = $_SESSION['admin'];

include "config/db.php";

$total_students = $conn->query("SELECT COUNT(*) as c FROM students")->fetch_assoc()['c'];
$total_violations = $conn->query("SELECT COUNT(*) as c FROM violations")->fetch_assoc()['c'];
$today_violations = $conn->query("SELECT COUNT(*) as c FROM violations WHERE DATE(date)=CURDATE()")->fetch_assoc()['c'];

$recent = $conn->query("SELECT * FROM violations ORDER BY date DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body.dark-mode{
background:#121212;
color:white;
}
.dark-mode .card{
background:#1e1e1e;
color:white;
}
.dark-mode table{
color:white;
}
.toggle-btn{
position:fixed;
top:20px;
right:20px;
z-index:1000;
}
.stat-card{
border-radius:12px;
transition:0.3s;
}
.stat-card:hover{
transform:scale(1.05);
}
.h23{
    color:black;
}
</style>

</head>

<body class="bg-light">

<button onclick="toggleDarkMode()" class="btn btn-dark toggle-btn">
🌙 Dark Mode
</button>

<div class="container mt-5">

<div class="d-flex justify-content-between align-items-center mb-4">
<h2 class="h23">Welcome, <?php echo $admin_name; ?> 👋</h2>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<!-- STATS -->

<div class="row text-center">

<div class="col-md-4">
<div class="card stat-card p-4 shadow">
<h2 id="totalStudents"><?php echo $total_students ?></h2>
<p>Total Students</p>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card p-4 shadow">
<h2 id="totalViolations"><?php echo $total_violations ?></h2>
<p>Total Violations</p>
</div>
</div>

<div class="col-md-4">
<div class="card stat-card p-4 shadow">
<h2 id="todayViolations"><?php echo $today_violations ?></h2>
<p>Today's Violations</p>
</div>
</div>

</div>

<hr>

<!-- ACTIONS -->

<h4 class="mt-4">Quick Actions</h4>

<div class="mb-4">
<a href="scan_ocr.php" class="btn btn-primary">Scan Student</a>
<a href="search_student.php" class="btn btn-success">Search Student</a>
<a href="daily_report.php" class="btn btn-warning">Daily Report</a>
<a href="charts.php" class="btn btn-info">Violation Charts</a>
<a href="export_pdf.php" class="btn btn-danger">Download PDF</a>
<a href="export_csv.php" class="btn btn-success">Download CSV</a>
<a href="manage_admins.php" class="btn btn-dark">Manage Admins</a>
</div>

<hr>

<!-- RECENT VIOLATIONS -->

<h4>Recent Violations</h4>

<table class="table table-bordered">

<tr>
<th>Roll No</th>
<th>Name</th>
<th>Violation</th>
<th>Date</th>
</tr>

<?php if($recent && $recent->num_rows > 0){ ?>

<?php while($row=$recent->fetch_assoc()){ ?>

<tr>

<td>
<a href="student_history.php?roll=<?php echo $row['student_id']; ?>">
<?php echo $row['student_id']; ?>
</a>
</td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['violation_type']; ?></td>

<td><?php echo $row['date']; ?></td>

</tr>

<?php } ?>

<?php } else { ?>

<tr>
<td colspan="4" class="text-center text-muted">
No violations found
</td>
</tr>

<?php } ?>

</table>

<hr>

<!-- CHART -->

<h4>Violations Chart</h4>
<canvas id="chart" height="100"></canvas>

<hr>

<!-- TOP VIOLATORS -->

<h4>Top Violators</h4>

<table class="table table-bordered">

<tr>
<th>Roll No</th>
<th>Total Violations</th>
</tr>

<?php
$top=$conn->query("
SELECT student_id, violation_count
FROM students
ORDER BY violation_count DESC
LIMIT 5
");

while($t=$top->fetch_assoc()){
?>

<tr>
<td>
<a href="student_history.php?roll=<?php echo $t['student_id']; ?>">
<?php echo $t['student_id']; ?>
</a>
</td>
<td><?php echo $t['violation_count']; ?></td>
</tr>

<?php } ?>

</table>

</div>

<script>

function toggleDarkMode(){
document.body.classList.toggle("dark-mode");
localStorage.setItem("theme",
document.body.classList.contains("dark-mode") ? "dark" : "light");
}

window.onload=function(){
if(localStorage.getItem("theme")==="dark"){
document.body.classList.add("dark-mode");
}
}

/* CHART */

const ctx=document.getElementById('chart');

const dashboardChart=new Chart(ctx,{
type:'bar',
data:{
labels:['Students','Violations','Today'],
datasets:[{
label:'System Stats',
data:[<?php echo $total_students ?>,<?php echo $total_violations ?>,<?php echo $today_violations ?>],
borderWidth:1
}]
}
});

/* LIVE UPDATE */

function updateDashboard(){

fetch("dashboard_stats.php")
.then(res=>res.json())
.then(data=>{
document.getElementById("totalStudents").innerText=data.students;
document.getElementById("totalViolations").innerText=data.violations;
document.getElementById("todayViolations").innerText=data.today;

dashboardChart.data.datasets[0].data=[
data.students,data.violations,data.today
];

dashboardChart.update();
});

}

setInterval(updateDashboard,5000);

</script>

</body>
</html>