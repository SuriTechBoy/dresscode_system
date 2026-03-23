<?php

include "config/db.php";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="violations.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['Roll No','Name','Violation','Date']);

$data = $conn->query("SELECT * FROM violations");

while($row = $data->fetch_assoc()){
    fputcsv($output, [
        $row['student_id'],
        $row['name'],
        $row['violation_type'],
        $row['date']
    ]);
}

fclose($output);
?>