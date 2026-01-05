<?php
require_once __DIR__ . "/../config/database.php";

class DashboardModel
{
    public static function stats()
    {
        $db = Database::connect();

        $students = $db->query("SELECT COUNT(*) c FROM students_info")
            ->fetch_assoc()["c"];

        $attendance = $db->query("SELECT COUNT(*) c FROM attendance")
            ->fetch_assoc()["c"];

        $present = $db->query(
            "SELECT COUNT(*) c FROM attendance WHERE status='Present'"
        )->fetch_assoc()["c"];

        return [$students, $attendance, $present];
    }
}
