<?php
require_once __DIR__ . "/../config/database.php";

class StudentReportModel
{

    /* SUMMARY REPORT */
    public static function summary($department, $year, $from, $to)
    {
        $db = Database::connect();

        $sql = "
        SELECT 
            s.id,
            s.roll_no,
            s.name,
            COUNT(a.id) AS total_lectures,
            SUM(a.status='Present') AS present_count,
            SUM(a.status='Absent') AS absent_count
        FROM students_info s
        LEFT JOIN attendance a 
            ON s.id = a.student_id
            AND a.date BETWEEN ? AND ?
        WHERE s.department=? AND s.year=?
        GROUP BY s.id
        ORDER BY s.roll_no
        ";

        $stmt = $db->prepare($sql);
        $stmt->bind_param("ssss", $from, $to, $department, $year);
        $stmt->execute();
        return $stmt->get_result();
    }

    /* SINGLE STUDENT REPORT */
    public static function studentDetail($student_id)
    {
        $db = Database::connect();

        return $db->query(
            "SELECT lecture_name, date, status 
             FROM attendance 
             WHERE student_id=$student_id
             ORDER BY date"
        );
    }

    /* STUDENT BASIC INFO */
    public static function studentInfo($id)
    {
        return Database::connect()
            ->query("SELECT * FROM students_info WHERE id=$id")
            ->fetch_assoc();
    }
}
