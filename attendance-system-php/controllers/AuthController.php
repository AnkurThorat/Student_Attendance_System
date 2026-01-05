<?php
session_start();

if (isset($_POST["login"])) {
    $_SESSION["teacher"] = [
        "name" => "Teacher",
        "role" => "admin"   // change to teacher if needed
    ];

    header("Location: ../index.php?page=dashboard");
    exit;
}
