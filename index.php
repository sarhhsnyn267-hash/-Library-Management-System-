<?php
require "config.php";
if (empty($_SESSION["librarian_id"])) {
    header("Location: login.php");
} else {
    header("Location: dashboard.php");
}
exit;
