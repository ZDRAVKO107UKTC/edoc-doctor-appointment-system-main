<?php

session_start();
include("../connection.php");
$useremail = require_user('p');

if (isset($_POST["booknow"])) {
    $userid = $database->execute_query("select pid from patient where pemail=?", [$useremail])->fetch_assoc()["pid"];
    $apponum = (int)$_POST["apponum"];
    $database->execute_query(
        "insert into appointment(pid,apponum,scheduleid,appodate) values (?,?,?,?)",
        [$userid, $apponum, $_POST["scheduleid"], $_POST["date"]]
    );
    header("location: appointment.php?action=booking-added&id=".$apponum."&titleget=none");
    exit;
}

header("location: schedule.php");
