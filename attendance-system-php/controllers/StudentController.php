<?php
require_once __DIR__ . "/../models/StudentModel.php";

if (isset($_POST["add_student"])) {
    $success = StudentModel::addStudent(
        $_POST["roll"],
        $_POST["name"],
        $_POST["department"],
        $_POST["year"]
    );

    header(
        "Location: ../index.php?page=add_student&status=" .
            ($success ? "ok" : "fail")
    );
    exit;
}
