<?php
require_once __DIR__ . "/../config/auth_check.php";
include "layout/header.php";
?>

<div class="container mt-5 col-md-6">
  <div class="card shadow p-4">
    <h4 class="mb-3">Add Student</h4>

    <?php if (@$_GET["status"]=="ok"): ?>
      <div class="alert alert-success">Student added successfully ✔</div>
    <?php endif; ?>

    <?php if (@$_GET["status"]=="fail"): ?>
      <div class="alert alert-danger">Roll number already exists ❌</div>
    <?php endif; ?>

    <form method="POST" action="controllers/StudentController.php">
      <input class="form-control mb-3" name="roll" placeholder="Roll Number" required>
      <input class="form-control mb-3" name="name" placeholder="Student Name" required>

      <select class="form-control mb-3" name="department">
        <option>Computer</option>
        <option>IT</option>
        <option>Mechanical</option>
        <option>Civil</option>
      </select>

      <select class="form-control mb-3" name="year">
        <option>FY</option>
        <option>SY</option>
        <option>TY</option>
      </select>

      <button class="btn btn-primary w-100" name="add_student">Save Student</button>
    </form>
  </div>
</div>
