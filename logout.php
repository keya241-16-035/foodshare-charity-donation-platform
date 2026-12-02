<?php
require_once "config/db_connect.php";

$_SESSION = [];
session_destroy();

header("Location: " . BASE_URL . "/login.php?logged_out=1");
exit();
?>
