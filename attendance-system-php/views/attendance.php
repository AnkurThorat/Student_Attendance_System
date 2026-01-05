<?php
require_once __DIR__ . "/../config/auth_check.php";
require_once __DIR__ . "/../models/StudentModel.php";
include "layout/header.php";

$department = $_GET["department"] ?? "";
$year = $_GET["year"] ?? "";

$students = [];
if ($department && $year) {
    $students = StudentModel::getByDepartmentAndYear($department, $year);
}
?>

<div class="container mt-5">
    <h4 class="mb-3">Take Attendance</h4>

    <?php if (@$_GET["error"] === "missing"): ?>
        <div class="alert alert-danger">
            Please fill all attendance details before submitting.
        </div>
    <?php endif; ?>

    <!-- FILTER FORM -->
    <form method="GET" action="index.php" class="row mb-3">
        <input type="hidden" name="page" value="attendance">

        <div class="col-md-3">
            <select name="department" class="form-select" required>
                <option value="">Select Department</option>
                <option value="Computer" <?= ($department == "Computer") ? "selected" : "" ?>>Computer</option>
                <option value="IT" <?= ($department == "IT") ? "selected" : "" ?>>IT</option>
                <option value="Mechanical" <?= ($department == "Mechanical") ? "selected" : "" ?>>Mechanical</option>
                <option value="Civil" <?= ($department == "Civil") ? "selected" : "" ?>>Civil</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="year" class="form-select" required>
                <option value="">Select Year</option>
                <option value="FY" <?= ($year == "FY") ? "selected" : "" ?>>FY</option>
                <option value="SY" <?= ($year == "SY") ? "selected" : "" ?>>SY</option>
                <option value="TY" <?= ($year == "TY") ? "selected" : "" ?>>TY</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Load Students</button>
        </div>
    </form>

    <!-- ATTENDANCE FORM -->
    <form method="POST" action="controllers/AttendanceController.php">

        <input type="hidden" name="department" value="<?= $department ?>">
        <input type="hidden" name="year" value="<?= $year ?>">

        <div class="row mb-3">
            <div class="col-md-3">
                <input class="form-control req" name="lecture" placeholder="Lecture Name">
            </div>
            <div class="col-md-2">
                <input class="form-control req" type="date" name="date">
            </div>
            <div class="col-md-2">
                <input class="form-control req" type="time" name="start_time">
            </div>
            <div class="col-md-2">
                <input class="form-control req" type="time" name="end_time">
            </div>
        </div>

        <?php if ($students && $students->num_rows > 0): ?>
            <div class="card shadow">
                <table class="table table-bordered mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Roll</th>
                            <th>Name</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($s = $students->fetch_assoc()): ?>
                            <tr>
                                <td><?= $s["roll_no"] ?></td>
                                <td><?= $s["name"] ?></td>
                                <td>
                                    <select name="<?= $s["id"] ?>" class="form-select status-select" disabled>
                                        <option>Present</option>
                                        <option>Absent</option>
                                    </select>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <button class="btn btn-success mt-3" name="submit_attendance" id="submitBtn" disabled>
                Submit Attendance
            </button>
        <?php endif; ?>
    </form>
</div>

<!-- JS VALIDATION -->
<script>
    const requiredInputs = document.querySelectorAll(".req");
    const statusSelects = document.querySelectorAll(".status-select");
    const submitBtn = document.getElementById("submitBtn");

    function checkFields() {
        let valid = true;
        requiredInputs.forEach(i => {
            if (!i.value) valid = false;
        });

        statusSelects.forEach(s => s.disabled = !valid);
        if (submitBtn) submitBtn.disabled = !valid;
    }

    requiredInputs.forEach(i => i.addEventListener("input", checkFields));
</script>