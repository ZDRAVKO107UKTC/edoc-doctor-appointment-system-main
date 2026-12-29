<?php

session_start();
include("../connection.php");
$useremail = require_user('d');

if (isset($_POST["id"])) {
    // Only this doctor's own sessions.
    $database->execute_query("delete schedule from schedule inner join doctor on doctor.docid=schedule.docid where schedule.scheduleid=? and doctor.docemail=?", [$_POST["id"], $useremail]);
}

header("location: schedule.php");
