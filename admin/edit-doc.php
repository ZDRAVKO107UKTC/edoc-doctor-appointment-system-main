<?php

session_start();
include("../connection.php");
require_user('a');

$error = '3';
$id = (int)($_POST['id00'] ?? 0);
$doctor = $database->execute_query("select docemail from doctor where docid=?", [$id])->fetch_assoc();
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
        $error = '4';
    }
}

header("location: doctors.php?action=edit&error=".$error."&id=".$id);
