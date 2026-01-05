<?php
class Database
{
    public static function connect()
    {
        $conn = new mysqli("localhost", "root", "", "attendance_system");
        if ($conn->connect_error) {
            die("Database Connection Failed");
        }
        return $conn;
    }
}
