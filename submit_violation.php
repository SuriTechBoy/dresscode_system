<?php

include "config/db.php";
require_once "send_email.php";

// 📥 GET DATA
$roll = $_POST['roll'];
$ocr_name = $_POST['name'];     
$ocr_branch = $_POST['branch']; 
$remarks = $_POST['remarks'];
$violations = implode(", ", $_POST['violation']);
$image = $_POST['image'];

// 🔐 CLEAN & FIX OCR ROLL
$roll = strtoupper(trim($roll));
$roll = preg_replace('/[^A-Z0-9]/', '', $roll); // remove garbage chars
$roll = mysqli_real_escape_string($conn, $roll);

// 🔍 STEP 1: CHECK STUDENT IN DB (SMART MATCH)
$sql = "SELECT * FROM students WHERE UPPER(student_id)=UPPER('$roll') LIMIT 1";
$check = $conn->query($sql);

if($check && $check->num_rows > 0){

    // ✅ FOUND → USE DB DATA
    $student = $check->fetch_assoc();

    $name = $student['name'];
    $branch = $student['department'];

}else{

    // ❗ TRY PARTIAL MATCH (OCR ERROR FIX)
    $sql2 = "SELECT * FROM students WHERE student_id LIKE '%$roll%' LIMIT 1";
    $check2 = $conn->query($sql2);

    if($check2 && $check2->num_rows > 0){

        // ✅ FOUND WITH PARTIAL MATCH
        $student = $check2->fetch_assoc();

        $name = $student['name'];
        $branch = $student['department'];
        $roll = $student['student_id']; // fix roll

    }else{

        // ❗ NOT FOUND → USE OCR DATA
        $name = $ocr_name;
        $branch = $ocr_branch;

        // 🚀 AUTO SAVE NEW STUDENT (ONLY IF NOT EXISTS)
        $conn->query("
            INSERT INTO students (student_id, name, department, year, violation_count)
            VALUES ('$roll', '$name', '$branch', 1, 0)
        ");
    }
}

// 📸 SAVE IMAGE
$image = str_replace('data:image/png;base64,','',$image);
$image = str_replace(' ','+',$image);

$data = base64_decode($image);
$file = "uploads/".time().".png";
file_put_contents($file,$data);

// 📝 INSERT VIOLATION (USES FINAL NAME)
$sql = "INSERT INTO violations(student_id,name,department,violation_type,remarks,id_card_image,date)
VALUES('$roll','$name','$branch','$violations','$remarks','$file',NOW())";

$conn->query($sql);

// 📈 UPDATE VIOLATION COUNT
$conn->query("
UPDATE students
SET violation_count = violation_count + 1
WHERE student_id='$roll'
");

// 🔔 CHECK EMAIL ALERT
$q = $conn->query("SELECT violation_count,name FROM students WHERE student_id='$roll'");
$row = $q->fetch_assoc();

$count = $row['violation_count'];
$student_name = $row['name'];

if($count > 5){
    sendViolationMail($student_name,$roll,$count);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4 text-center">

<h3 class="text-success">Complaint Recorded Successfully</h3>

<br>

<div class="mt-3">

<a href="scan_ocr.php" class="btn btn-primary me-2">
Scan Next Student
</a>

<a href="login.php" class="btn btn-dark">
Go to Admin Dashboard
</a>

</div>

</div>

</div>
<button onclick="history.back()" class="btn btn-secondary">
⬅ Back
</button>
</body>
</html>