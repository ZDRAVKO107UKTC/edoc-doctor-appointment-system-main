<?php

session_start();
include("../connection.php");
require_user('a');

if ($_POST) {
    $title = $_POST["title"];
    $database->execute_query(
        "insert into schedule (docid,title,scheduledate,scheduletime,nop) values (?,?,?,?,?)",
        [$_POST["docid"], $title, $_POST["date"], $_POST["time"], $_POST["nop"]]
    );
    header("location: schedule.php?action=session-added&title=".rawurlencode($title));
    exit;
}

header("location: schedule.php");
