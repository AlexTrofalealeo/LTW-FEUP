<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
// Create connection
session_start();
$db = databaseConnection();

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);
if ( !preg_match ("/^[a-zA-Z\s-]+$/", $_POST['name'])) {
  $_SESSION['message']='Invalid name. You can only use letters, spaces and hyphen.';
  header("Location: ../pages/register.php");
  exit();
}
if ( !preg_match ("/^[a-zA-Z0-9\s_.]+$/", $_POST['username'])) {
  $_SESSION['message']='Invalid username. You can only use letters, numbers, spaces, periods and underscores.';
  header("Location: ../pages/register.php");
  exit();
}
if ( !preg_match ("/^[a-zA-Z0-9_@.]+$/", $_POST['email'])) {
  $_SESSION['message']='Invalid email.';
  header("Location: ../pages/register.php");
  exit();
}
// Process form data
if (User::createUser($db,$_POST['name'],$_POST['username'],$_POST['email'],$password)) {
  $user = User::getUserByUsername($db,$_POST['username']);
  $_SESSION['id'] = $user->id;
  $_SESSION['status'] = $user->status;
  header("Location: ../pages/profile.php");
  exit();
} else {
  $_SESSION['message']='Username or e-mail already used.';
  header("Location: ../pages/register.php");
  exit();
}
?>
