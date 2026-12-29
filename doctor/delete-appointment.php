<?php

session_start();
include("../connection.php");
$useremail = require_user('d');

if (isset($_POST["id"])) {
    // Only appointments in this doctor's own sessions.
    $database->execute_query("delete appointment from appointment inner join schedule on schedule.scheduleid=appointment.scheduleid inner join doctor on doctor.docid=schedule.docid where appointment.appoid=? and doctor.docemail=?", [$_POST["id"], $useremail]);
}

header("location: appointment.php");
