<?php
require_once __DIR__ . "/../config/database.php";

class StudentModel
{

    public static function addStudent($roll, $name, $dept, $year)
    {
        $db = Database::connect();
        $stmt = $db->prepare(
            "INSERT INTO students_info (roll_no, name, department, year)
             VALUES (?, ?, ?, ?)"
        );
        try {
            $stmt->bind_param("ssss", $roll, $name, $dept, $year);
            $stmt->execute();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getAll()
    {
        return Database::connect()
            ->query("SELECT * FROM students_info ORDER BY roll_no");
    }

    // public static function getByDepartment($dept)
    // {
    //     $db = Database::connect();
    //     $stmt = $db->prepare(
    //         "SELECT * FROM students_info WHERE department=? ORDER BY roll_no"
    //     );
    //     $stmt->bind_param("s", $dept);
    //     $stmt->execute();
    //     return $stmt->get_result();
    // }
    public static function getByDepartmentAndYear($department, $year)
    {
        $db = Database::connect();

        $stmt = $db->prepare(
            "SELECT * FROM students_info 
         WHERE department=? AND year=? 
         ORDER BY roll_no"
        );
        $stmt->bind_param("ss", $department, $year);
        $stmt->execute();
        return $stmt->get_result();
    }

    public static function addStudentBulk($students, $department)
    {
        $db = Database::connect();
        $inserted = 0;
        $skipped = 0;

        foreach ($students as $s) {
            $stmt = $db->prepare(
                "INSERT INTO students_info (roll_no, name, department, year)
             VALUES (?, ?, ?, ?)"
            );

            try {
                $stmt->bind_param(
                    "ssss",
                    $s["roll_no"],
                    $s["name"],
                    $department,
                    $s["year"]
                );
                $stmt->execute();
                $inserted++;
            } catch (Exception $e) {
                $skipped++; // duplicate roll_no
            }
        }

        return [$inserted, $skipped];
    }
    public static function getByDepartmentFilter($department)
    {
        $db = Database::connect();

        if ($department === "all" || empty($department)) {
            return $db->query("SELECT * FROM students_info ORDER BY roll_no");
        }

        $stmt = $db->prepare(
            "SELECT * FROM students_info WHERE department=? ORDER BY roll_no"
        );
        $stmt->bind_param("s", $department);
        $stmt->execute();
        return $stmt->get_result();
    }
    public static function getFilteredStudents($dept, $year, $search, $limit, $offset)
    {
        $db = Database::connect();

        $search = "%$search%";

        $stmt = $db->prepare(
            "SELECT * FROM students_info
         WHERE department=? 
           AND year LIKE ?
           AND (roll_no LIKE ? OR name LIKE ?)
         ORDER BY roll_no
         LIMIT ? OFFSET ?"
        );

        $stmt->bind_param(
            "ssssii",
            $dept,
            $year,
            $search,
            $search,
            $limit,
            $offset
        );

        $stmt->execute();
        return $stmt->get_result();
    }

    public static function countFilteredStudents($dept, $year, $search)
    {
        $db = Database::connect();
        $search = "%$search%";

        $stmt = $db->prepare(
            "SELECT COUNT(*) c FROM students_info
         WHERE department=? 
           AND year LIKE ?
           AND (roll_no LIKE ? OR name LIKE ?)"
        );

        $stmt->bind_param("ssss", $dept, $year, $search, $search);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()["c"];
    }
}
