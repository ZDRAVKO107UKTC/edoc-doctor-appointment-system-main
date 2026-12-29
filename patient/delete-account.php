<?php

session_start();
include("../connection.php");
$useremail = require_user('p');

if (isset($_POST["id"])) {
    // Always the signed-in patient's own account, whatever id was posted.
    $database->execute_query("delete from webuser where email=?", [$useremail]);
    $database->execute_query("delete from patient where pemail=?", [$useremail]);
    header("location: ../logout.php");
    exit;
}

header("location: settings.php");
