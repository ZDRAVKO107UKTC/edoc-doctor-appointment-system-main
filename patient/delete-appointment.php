<?php

session_start();
include("../connection.php");
$useremail = require_user('p');

if (isset($_POST["id"])) {
    // Only this patient's own appointments.
    $database->execute_query("delete appointment from appointment inner join patient on patient.pid=appointment.pid where appointment.appoid=? and patient.pemail=?", [$_POST["id"], $useremail]);
}

header("location: appointment.php");
