<?php include "layout/header.php"; ?>

<div class="container mt-5">

    <!-- PAGE TITLE -->
    <div class="mb-4">
        <h4 class="fw-bold">Student Profile</h4>
        <p class="text-muted mb-0">Detailed attendance overview</p>
    </div>

    <!-- STUDENT INFO CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title mb-2"><?= htmlspecialchars($student["name"]) ?></h5>
            <p class="mb-1"><strong>Roll No:</strong> <?= htmlspecialchars($student["roll_no"]) ?></p>
            <p class="mb-0">
                <strong>Department:</strong> <?= htmlspecialchars($student["department"]) ?> |
                <strong>Year:</strong> <?= htmlspecialchars($student["year"]) ?>
            </p>
        </div>
    </div>

    <!-- CHART CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h6 class="text-center mb-3 fw-semibold">Attendance Overview</h6>

            <div class="chart-wrapper">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ATTENDANCE TABLE -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 20%">Date</th>
                        <th>Lecture</th>
                        <th style="width: 20%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $present = 0;
                    $absent = 0;
                    while ($a = $records->fetch_assoc()): ($a["status"] === "Present") ? $present++ : $absent++;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($a["date"]) ?></td>
                            <td><?= htmlspecialchars($a["lecture_name"]) ?></td>
                            <td>
                                <span class="badge <?= $a["status"] === "Present" ? 'bg-success' : 'bg-danger' ?>">
                                    <?= htmlspecialchars($a["status"]) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                    <?php if (($present + $absent) === 0): ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No attendance records available
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- CHART RESPONSIVE CSS -->
<style>
    .chart-wrapper {
        position: relative;
        width: 100%;
        height: 320px;
        /* Desktop */
    }

    @media (max-width: 992px) {
        .chart-wrapper {
            height: 260px;
            /* Tablet */
        }
    }

    @media (max-width: 576px) {
        .chart-wrapper {
            height: 200px;
            /* Mobile */
        }
    }
</style>

<?php
$total = $present + $absent;

$presentPercent = $total > 0 ? round(($present / $total) * 100, 1) : 0;
$absentPercent  = $total > 0 ? round(($absent / $total) * 100, 1) : 0;
?>


<!-- CHART SCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById("attendanceChart");

    new Chart(ctx, {
        type: "pie",
        data: {
            labels: [
                "Present (<?= $presentPercent ?>%)",
                "Absent (<?= $absentPercent ?>%)"
            ],
            datasets: [{
                data: [<?= $presentPercent ?>, <?= $absentPercent ?>],
                backgroundColor: ["#28a745", "#dc3545"],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                }
            }
        }
    });
</script>