<?php
require_once __DIR__ . "/../config/auth_check.php";
require_once __DIR__ . "/../models/StudentModel.php";
include "layout/header.php";

/* Defaults */
$department = $_GET["department"] ?? "Computer";
$year = $_GET["year"] ?? "%";
$search = $_GET["search"] ?? "";
$pageNo = $_GET["p"] ?? 1;

$limit = 5;
$offset = ($pageNo - 1) * $limit;

/* Data */
$data = StudentModel::getFilteredStudents(
  $department,
  $year,
  $search,
  $limit,
  $offset
);

$total = StudentModel::countFilteredStudents(
  $department,
  $year,
  $search
);

$totalPages = ceil($total / $limit);
?>

<div class="container mt-5">
  <h4 class="mb-3">Student List</h4>

  <!-- FILTER BAR -->
  <form method="GET" action="index.php" class="row g-2 mb-3">
    <input type="hidden" name="page" value="student_list">

    <div class="col-md-2">
      <select name="department" class="form-select">
        <option <?= ($department == "Computer") ? "selected" : "" ?>>Computer</option>
        <option <?= ($department == "IT") ? "selected" : "" ?>>IT</option>
        <option <?= ($department == "Mechanical") ? "selected" : "" ?>>Mechanical</option>
        <option <?= ($department == "Civil") ? "selected" : "" ?>>Civil</option>
      </select>
    </div>

    <div class="col-md-2">
      <select name="year" class="form-select">
        <option value="%">All Years</option>
        <option value="FY" <?= ($year == "FY") ? "selected" : "" ?>>FY</option>
        <option value="SY" <?= ($year == "SY") ? "selected" : "" ?>>SY</option>
        <option value="TY" <?= ($year == "TY") ? "selected" : "" ?>>TY</option>
      </select>
    </div>

    <div class="col-md-3">
      <input class="form-control"
        name="search"
        placeholder="Search roll or name"
        value="<?= htmlspecialchars($search) ?>">
    </div>

    <div class="col-md-2">
      <button class="btn btn-primary w-100">Filter</button>
    </div>

    <div class="col-md-3">
      <a class="btn btn-success w-100"
        href="controllers/ExportStudentsController.php?department=<?= $department ?>&year=<?= $year ?>&search=<?= $search ?>">
        Export CSV
      </a>
    </div>
  </form>

  <!-- TABLE -->
  <div class="card shadow">
    <table class="table table-bordered table-striped mb-0">
      <thead class="table-dark">
        <tr>
          <th>Roll</th>
          <th>Name</th>
          <th>Department</th>
          <th>Year</th>
          <th>Profile</th>
        </tr>
      </thead>

      <tbody>
        <?php if ($data->num_rows > 0): ?>
          <?php while ($s = $data->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($s["roll_no"]) ?></td>
              <td><?= htmlspecialchars($s["name"]) ?></td>
              <td><?= htmlspecialchars($s["department"]) ?></td>
              <td><?= htmlspecialchars($s["year"]) ?></td>
              <td>
                <a class="btn btn-sm btn-info"
                  href="controllers/StudentReportController.php?action=profile&id=<?= $s["id"] ?>">
                  View
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-center text-muted">
              No students found
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- PAGINATION -->
  <nav class="mt-3">
    <ul class="pagination">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= ($i == $pageNo) ? "active" : "" ?>">
          <a class="page-link"
            href="index.php?page=student_list&department=<?= $department ?>&year=<?= $year ?>&search=<?= $search ?>&p=<?= $i ?>">
            <?= $i ?>
          </a>
        </li>
      <?php endfor; ?>
    </ul>
  </nav>

</div>