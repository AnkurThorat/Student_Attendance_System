<?php
require_once __DIR__ . "/../config/database.php";

class AttendanceModel
{

    public static function save($sid, $lecture, $date, $start, $end, $status)
    {
        $db = Database::connect();
        $stmt = $db->prepare(
            "INSERT INTO attendance
            (student_id, lecture_name, date, start_time, end_time, status)
            VALUES (?, ?, ?, ?, ?, ?)"
        );
        try {
            $stmt->bind_param("isssss", $sid, $lecture, $date, $start, $end, $status);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function report()
    {
        return Database::connect()->query(
            "SELECT s.roll_no, s.name, s.department, a.*
             FROM attendance a
             JOIN students_info s ON s.id = a.student_id"
        );
    }
    public static function attendanceStats()
    {
        $db = Database::connect();
        return $db->query(
            "SELECT status, COUNT(*) total 
         FROM attendance GROUP BY status"
        );
    }
    public static function studentSummary($student_id)
    {
        $db = Database::connect();
        return $db->query(
            "SELECT status, COUNT(*) total 
         FROM attendance 
         WHERE student_id=$student_id
         GROUP BY status"
        );
    }
}
