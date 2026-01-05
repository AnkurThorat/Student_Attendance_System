<?php
require_once __DIR__ . "/../models/StudentReportModel.php";

if (isset($_GET["action"]) && $_GET["action"] == "profile") {

    $student = StudentReportModel::studentInfo($_GET["id"]);
    $records = StudentReportModel::studentDetail($_GET["id"]);

    include __DIR__ . "/../views/student_profile.php";
    exit;
}

/* SUMMARY REPORT */
$department = $_GET["department"] ?? "Computer";
$year = $_GET["year"] ?? "FY";
$from = $_GET["from"] ?? date("Y-m-01");
$to = $_GET["to"] ?? date("Y-m-d");

$data = StudentReportModel::summary($department, $year, $from, $to);

include __DIR__ . "/../views/student_report.php";
