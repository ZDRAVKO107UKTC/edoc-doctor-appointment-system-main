<?php

session_start();
include("../connection.php");
$useremail = require_user('a');

if (isset($_POST["id"])) {
    $doctor = $database->execute_query("select docemail from doctor where docid=?", [$_POST["id"]])->fetch_assoc();
    if ($doctor) {
        $database->execute_query("delete from webuser where email=?", [$doctor["docemail"]]);
        $database->execute_query("delete from doctor where docemail=?", [$doctor["docemail"]]);
    }
}

header("location: doctors.php");
