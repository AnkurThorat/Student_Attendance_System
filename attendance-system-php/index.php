<?php
$page = $_GET["page"] ?? "login";
include __DIR__ . "/views/$page.php";
