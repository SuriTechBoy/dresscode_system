<?php
include "config/db.php";

// 📥 GET DATA
$roll = $_POST['roll'] ?? '';
$ocr_name = $_POST['name'] ?? '';
$ocr_branch = $_POST['branch'] ?? '';
$image = $_POST['image'] ?? '';

// 🔐 Clean roll
$roll = strtoupper(trim($roll));
$roll = preg_replace('/[^A-Z0-9]/', '', $roll);

// 🔍 FETCH FROM DB
$result = $conn->query("SELECT * FROM students WHERE student_id='$roll'");

if($result && $result->num_rows > 0){

  $student = $result->fetch_assoc();

$name = $student['name'];          
$branch = $student['department'];
$count = $student['violation_count'];
$year = $student['academic_year'];   

}else{

    // ❗ OCR fallback ONLY if not found
    $name = $ocr_name ?: "Unknown Student";
    $branch = $ocr_branch ?: "N/A";
    $year = $student['academic_year'] ?? "N/A";
    $count = 0;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Student Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">

<style>
body.dark-mode{
    background:#121212;
    color:white;
}

.dark-mode .card{
    background:#1e1e1e;
    color:white;
}

.dark-mode input, .dark-mode textarea{
    background:#333;
    color:white;
    border:1px solid #555;
}

.toggle-btn{
    position:fixed;
    top:20px;
    right:20px;
    z-index:1000;
}
</style>

</head>

<body class="bg-light">

<button onclick="toggleDarkMode()" class="btn btn-dark toggle-btn">
🌙 Dark Mode
</button>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="text-center">Student Details</h3>

<div class="row mt-4 align-items-center">

<div class="col-md-6 text-center">
<img src="<?php echo $image ?>" class="img-fluid rounded shadow" style="max-width:450px;">
</div>

<div class="col-md-6">

<h4 class="mb-3"><?php echo $name ?></h4>

<p><b>Roll No:</b> <?php echo $roll ?></p>
<p><b>Branch:</b> <?php echo $branch ?></p>
<p><b>Academic Year:</b> <?php echo $year ?></p>
<p><b>Total Violations:</b> <?php echo $count ?></p>

<?php
if($count <= 2){
    echo "<p style='color:green'><b>🟢 Low Risk</b></p>";
}
elseif($count <= 5){
    echo "<p style='color:orange'><b>🟡 Medium Risk</b></p>";
}
else{
    echo "<p style='color:red'><b>🔴 High Risk</b></p>";
}

if($count > 3){
    echo "<p style='color:red'><b>⚠ Warning: Frequent Violation</b></p>";
}
?>

</div>

</div>

<hr>

<h4>Dress Code Violations</h4>

<form action="submit_violation.php" method="POST">

<input type="hidden" name="roll" value="<?php echo $roll ?>">
<input type="hidden" name="name" value="<?php echo $name ?>">
<input type="hidden" name="branch" value="<?php echo $branch ?>">
<input type="hidden" name="image" value="<?php echo $image ?>">

<div class="form-check">
<input class="form-check-input" type="checkbox" name="violation[]" value="No Shoes">
<label>No Shoes</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="violation[]" value="Not Inshirt">
<label>Not Inshirt</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="violation[]" value="Jeans Pant">
<label>Jeans Pant</label>
</div>

<div class="form-check">
<input class="form-check-input" type="checkbox" name="violation[]" value="No ID Card">
<label>No ID Card</label>
</div>

<br>

<label><b>Remarks / Reason</b></label>

<textarea name="remarks" class="form-control" placeholder="Enter reason for violation..."></textarea>

<br>

<button type="submit" class="btn btn-danger">
Submit Complaint
</button>

<a href="scan_ocr.php" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

<script>
// validation
document.querySelector("form").addEventListener("submit", function(e){
    let checked = document.querySelectorAll('input[name="violation[]"]:checked');
    if(checked.length === 0){
        alert("⚠ Please select at least one violation");
        e.preventDefault();
    }
});

// dark mode
function toggleDarkMode(){
    document.body.classList.toggle("dark-mode");
    localStorage.setItem("theme",
        document.body.classList.contains("dark-mode") ? "dark" : "light"
    );
}

window.onload=function(){
    if(localStorage.getItem("theme")==="dark"){
        document.body.classList.add("dark-mode");
    }
}
</script>

</body>
</html>