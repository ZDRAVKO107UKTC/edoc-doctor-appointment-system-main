<?php

session_start();
include("../connection.php");
$useremail = require_user('a');

if (isset($_POST["id"])) {
    $database->execute_query("delete from schedule where scheduleid=?", [$_POST["id"]]);
}

header("location: schedule.php");
