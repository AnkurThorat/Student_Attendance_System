<?php
require_once __DIR__ . "/../models/StudentModel.php";

if (!isset($_POST["upload_students"])) {
    header("Location: ../index.php?page=upload_students");
    exit;
}

if (!isset($_FILES["student_file"]) || $_FILES["student_file"]["error"] !== 0) {
    header("Location: ../index.php?page=upload_students&error=file");
    exit;
}

$department = $_POST["department"];
$tmpPath = $_FILES["student_file"]["tmp_name"];
$fileName = $_FILES["student_file"]["name"];
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

if ($ext !== "csv") {
    header("Location: ../index.php?page=upload_students&error=type");
    exit;
}

$file = fopen($tmpPath, "r");
$students = [];
$isHeader = true;

while (($row = fgetcsv($file)) !== false) {
    if ($isHeader) {
        $isHeader = false;
        continue;
    }

    if (empty($row[0])) continue;

    $students[] = [
        "roll_no" => trim($row[0]),
        "name"    => trim($row[1]),
        "year"    => trim($row[2])
    ];
}

fclose($file);

[$inserted, $skipped] =
    StudentModel::addStudentBulk($students, $department);

header(
    "Location: ../index.php?page=student_list&inserted=$inserted&skipped=$skipped"
);
exit;
