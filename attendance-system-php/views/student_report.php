<?php include "layout/header.php"; ?>

<div class="container mt-5">
    <h4>Student Attendance Report</h4>

    <form method="GET" class="row mb-3">
        <input type="hidden" name="page" value="student_report">

        <div class="col-md-2">
            <select name="department" class="form-select">
                <option>Computer</option>
                <option>IT</option>
                <option>Mechanical</option>
                <option>Civil</option>
            </select>
        </div>

        <div class="col-md-2">
            <select name="year" class="form-select">
                <option>FY</option>
                <option>SY</option>
                <option>TY</option>
            </select>
        </div>

        <div class="col-md-2">
            <input type="date" name="from" class="form-control" value="<?= $from ?>">
        </div>

        <div class="col-md-2">
            <input type="date" name="to" class="form-control" value="<?= $to ?>">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Roll</th>
                <th>Name</th>
                <th>Total</th>
                <th>Present</th>
                <th>%</th>
                <th>Status</th>
                <th>View</th>
            </tr>
        </thead>

        <tbody>
            <?php while ($r = $data->fetch_assoc()):
                $percent = $r["total_lectures"] > 0
                    ? round(($r["present_count"] / $r["total_lectures"]) * 100)
                    : 0;

                $status = $percent >= 75 ? "Eligible" : "Not Eligible";
                $color = $percent >= 75 ? "success" : "danger";
            ?>
                <tr>
                    <td><?= $r["roll_no"] ?></td>
                    <td><?= $r["name"] ?></td>
                    <td><?= $r["total_lectures"] ?></td>
                    <td><?= $r["present_count"] ?></td>
                    <td><?= $percent ?>%</td>
                    <td><span class="badge bg-<?= $color ?>"><?= $status ?></span></td>
                    <td>
                        <a class="btn btn-sm btn-info"
                            href="controllers/StudentReportController.php?action=profile&id=<?= $r["id"] ?>">
                            View
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>