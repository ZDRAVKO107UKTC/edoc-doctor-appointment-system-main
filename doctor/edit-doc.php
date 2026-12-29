<?php

session_start();
include("../connection.php");
$useremail = require_user('d');

$error = '3';
// Doctors can only edit their own record, whatever id was posted.
$doctor = $database->execute_query("select docid, docemail from doctor where docemail=?", [$useremail])->fetch_assoc();
$id = $doctor["docid"] ?? 0;
if ($_POST && $doctor) {
    $email = $_POST['email'];
    $taken = $email !== $doctor['docemail']
        && $database->execute_query("select 1 from webuser where email=?", [$email])->num_rows > 0;
    if ($_POST['password'] !== $_POST['cpassword']) {
        $error = '2';
    } elseif ($taken) {
        $error = '1';
    } else {
        $database->execute_query(
            "update doctor set docemail=?,docname=?,docpassword=?,docnic=?,doctel=?,specialties=? where docid=?",
            [$email, $_POST['name'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['nic'], $_POST['Tele'], $_POST['spec'], $id]
        );
        $database->execute_query("update webuser set email=? where email=?", [$email, $doctor['docemail']]);
        $_SESSION['user'] = $email;
        $error = '4';
    }
}

header("location: settings.php?action=edit&error=".$error."&id=".$id);
