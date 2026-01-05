<?php
require_once __DIR__ . "/../models/AttendanceModel.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=attendance.xls");

$data = AttendanceModel::report();

echo "Roll\tName\tLecture\tDate\tStatus\n";

while ($r = $data->fetch_assoc()) {
    echo "{$r['roll_no']}\t{$r['name']}\t{$r['lecture_name']}\t{$r['date']}\t{$r['status']}\n";
}
