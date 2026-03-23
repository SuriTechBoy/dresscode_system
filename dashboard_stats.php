<?php

include "config/db.php";

$totalStudents = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];

$totalViolations = $conn->query("SELECT COUNT(*) as total FROM violations")->fetch_assoc()['total'];

$todayViolations = $conn->query("SELECT COUNT(*) as total FROM violations WHERE DATE(date)=CURDATE()")->fetch_assoc()['total'];

echo json_encode([
"students"=>$totalStudents,
"violations"=>$totalViolations,
"today"=>$todayViolations
]);

?>