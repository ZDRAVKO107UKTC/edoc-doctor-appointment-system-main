<?php

session_start();
include("../connection.php");
$useremail = require_user('p');

$error = '3';
// Patients can only edit their own record, whatever id was posted.
$patient = $database->execute_query("select pid, pemail from patient where pemail=?", [$useremail])->fetch_assoc();
$id = $patient["pid"] ?? 0;
if ($_POST && $patient) {
    $email = $_POST['email'];
    $taken = $email !== $patient['pemail']
        && $database->execute_query("select 1 from webuser where email=?", [$email])->num_rows > 0;
    if ($_POST['password'] !== $_POST['cpassword']) {
        $error = '2';
    } elseif ($taken) {
        $error = '1';
    } else {
        $database->execute_query(
            "update patient set pemail=?,pname=?,ppassword=?,pnic=?,ptel=?,paddress=? where pid=?",
            [$email, $_POST['name'], password_hash($_POST['password'], PASSWORD_DEFAULT), $_POST['nic'], $_POST['Tele'], $_POST['address'], $id]
        );
        $database->execute_query("update webuser set email=? where email=?", [$email, $patient['pemail']]);
        $_SESSION['user'] = $email;
        $error = '4';
    }
}

header("location: settings.php?action=edit&error=".$error."&id=".$id);
