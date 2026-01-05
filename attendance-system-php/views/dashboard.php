<?php
require_once __DIR__ . "/../config/auth_check.php";
require_once __DIR__ . "/../models/DashboardModel.php";
require_once __DIR__ . "/../models/AttendanceModel.php";

[$students, $attendance, $presentCount] = DashboardModel::stats();

/* Attendance chart data */
$stats = AttendanceModel::attendanceStats();
$present = 0;
$absent = 0;

while ($s = $stats->fetch_assoc()) {
    if ($s["status"] === "Present") $present = $s["total"];
    if ($s["status"] === "Absent") $absent = $s["total"];
}

include "layout/header.php";
?>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mt-5">
    <h3 class="mb-4">Dashboard</h3>

    <?php if (@$_GET["msg"] === "attendance"): ?>
        <div class="alert alert-success">Attendance saved successfully ✔</div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h6>Total Students</h6>
                <h2><?= $students ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h6>Total Attendance Records</h6>
                <h2><?= $attendance ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center p-3">
                <h6>Present Count</h6>
                <h2><?= $presentCount ?></h2>
            </div>
        </div>
    </div>

    <!-- CHART CARD -->
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-12">
            <div class="card shadow p-4">
                <h5 class="text-center mb-3">Attendance Overview</h5>

                <div class="chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CHART STYLE -->
<style>
.chart-container {
    position: relative;
    width: 100%;
    height: 300px;
}

@media (max-width: 768px) {
    .chart-container {
        height: 250px;
    }
}

@media (max-width: 576px) {
    .chart-container {
        height: 200px;
    }
}
</style>

<!-- CHART SCRIPT -->
<script>
const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Present', 'Absent'],
        datasets: [{
            data: [<?= $present ?>, <?= $absent ?>],
            backgroundColor: ['#28a745', '#dc3545'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    boxWidth: 12,
                    padding: 15
                }
            }
        }
    }
});
</script>
