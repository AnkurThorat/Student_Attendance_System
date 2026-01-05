<?php
require_once __DIR__ . "/../models/StudentModel.php";

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=students_export.csv");

$dept = $_GET["department"] ?? "Computer";
$year = $_GET["year"] ?? "%";
$search = $_GET["search"] ?? "";

$data = StudentModel::getFilteredStudents($dept, $year, $search, 10000, 0);

$output = fopen("php://output", "w");
fputcsv($output, ["Roll No", "Name", "Department", "Year"]);

while ($s = $data->fetch_assoc()) {
    fputcsv($output, [
        $s["roll_no"],
        $s["name"],
        $s["department"],
        $s["year"]
    ]);
}
fclose($output);
exit;
