<?php
require_once __DIR__ . "/../config/auth_check.php";
include "layout/header.php";
?>

<div class="container mt-5 col-md-6">
    <div class="card shadow p-4">
        <h4 class="mb-3">Upload Students (CSV)</h4>

        <?php if (@$_GET["error"] === "type"): ?>
            <div class="alert alert-danger">
                Only CSV files are supported.
            </div>
        <?php endif; ?>

        <div class="alert alert-info">
            CSV format: <b>roll_no, name, year</b>
        </div>

        <form method="POST"
            action="controllers/StudentUploadController.php"
            enctype="multipart/form-data">


            <select class="form-control mb-3" name="department" required>
                <option value="">Select Department</option>
                <option>Computer</option>
                <option>IT</option>
                <option>Mechanical</option>
                <option>Civil</option>
            </select>

            <input type="file"
                name="student_file"
                class="form-control mb-3"
                accept=".csv"
                required>

            <button class="btn btn-success w-100" name="upload_students">
                Upload CSV
            </button>
        </form>
    </div>
</div>