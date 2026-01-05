<?php
if ($_SESSION["teacher"]["role"] !== "admin") {
    echo "<div class='alert alert-danger'>Access Denied</div>";
    exit;
}
