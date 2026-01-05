<?php
require_once __DIR__ . "/../config/auth_check.php";
require_once __DIR__ . "/../models/AttendanceModel.php";
include "layout/header.php";
$data = AttendanceModel::report();
?>

<div class="container mt-5">
    <h4>Attendance Report <a class="btn btn-success" href="controllers/ExportController.php">Export Excel</a>
    </h4>

    <div class="card shadow">
        <form method="GET" class="row mb-3">
            <input type="hidden" name="page" value="attendance_report">
            <div class="col">
                <input class="form-control" name="roll" placeholder="Search by Roll">
            </div>
            <div class="col">
                <input class="form-control" type="date" name="date">
            </div>
            <div class="col">
                <button class="btn btn-primary">Filter</button>
            </div>
        </form>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Roll</th>
                    <th>Name</th>
                    <th>Lecture</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($r = $data->fetch_assoc()): ?>
                    <tr>
                        <td><?= $r["roll_no"] ?></td>
                        <td><?= $r["name"] ?></td>
                        <td><?= $r["lecture_name"] ?></td>
                        <td><?= $r["date"] ?></td>
                        <td><?= $r["status"] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>