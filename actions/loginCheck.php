<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
// Create connection
session_start();
$db = databaseConnection();

// Process form data
$user = User::getUserByUsername($db, $_POST['username']);
if($user){
  if(password_verify($_POST['password'],$user->password)){
    $_SESSION['id'] = $user->id;
    $_SESSION['status'] = $user->status;
    header("Location: ../pages/profile.php");
    exit();
  }
  else{
    $_SESSION['message']='Wrong password!';
    header("Location: ../pages/login.php");
    exit();
  }
}
else{
  $_SESSION['message']='Wrong username!';
  header("Location:../pages/profile.php");
  exit();
}
?>



