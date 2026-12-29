<?php

session_start();
include("../connection.php");
$useremail = require_user('a');

if (isset($_POST["id"])) {
    $database->execute_query("delete from appointment where appoid=?", [$_POST["id"]]);
}

header("location: appointment.php");
