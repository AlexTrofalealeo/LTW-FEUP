<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/departments_class.php');
// Create connection
$db = databaseConnection();
session_start();
// Process form data
$department=preg_replace ("/[^a-zA-Z\s]/", '', $_POST['name']);
Department::createDepartment($db, $department);

header("Location: ../pages/departments.php");
exit();
?>