<?php

session_start();
include("../connection.php");
require_user('a');

$error = '3';
if ($_POST) {
    $email = $_POST['email'];
    if ($_POST['password'] !== $_POST['cpassword']) {
        $error = '2';
    } elseif ($database->execute_query("select 1 from webuser where email=?", [$email])->num_rows > 0) {
        $error = '1';
    } else {
        $database->execute_query(
            "insert into doctor(docemail,docname,docpassword,docnic,doctel,specialties) values(?,?,?,?,?,?)",
            [$email, $_POST['name'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['nic'], $_POST['Tele'], $_POST['spec']]
        );
        $database->execute_query("insert into webuser values(?,'d')", [$email]);
        $error = '4';
    }
}

header("location: doctors.php?action=add&error=".$error);
