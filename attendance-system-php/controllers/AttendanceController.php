<?php
require_once __DIR__ . "/../models/StudentModel.php";
require_once __DIR__ . "/../models/AttendanceModel.php";

if (isset($_POST["submit_attendance"])) {

    // Mandatory fields
    if (
        empty($_POST["department"]) ||
        empty($_POST["year"]) ||
        empty($_POST["lecture"]) ||
        empty($_POST["date"]) ||
        empty($_POST["start_time"]) ||
        empty($_POST["end_time"])
    ) {
        header("Location: ../index.php?page=attendance&error=missing");
        exit;
    }

    $students = StudentModel::getByDepartmentAndYear(
        $_POST["department"],
        $_POST["year"]
    );

    while ($s = $students->fetch_assoc()) {
        $status = $_POST[$s["id"]] ?? "Absent";

        AttendanceModel::save(
            $s["id"],
            $_POST["lecture"],
            $_POST["date"],
            $_POST["start_time"],
            $_POST["end_time"],
            $status
        );
    }

    header("Location: ../index.php?page=dashboard&msg=attendance");
    exit;
}
