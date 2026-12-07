<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
// Create connection
session_start();
$db = databaseConnection();

if($_POST['new_password']!=$_POST['confirm_password']){
    $_SESSION['message']='Confirm your password correctly.';
    header("Location: ../pages/settings.php");
    exit();
}
if($_POST['new_password']==$_POST['password']){
    $_SESSION['message']='The new password must be different.';
    header("Location: ../pages/settings.php");
    exit();
}
$user=User::getUserByUsername($db,$_POST['username']);
if($user){
    if($user->id==$_SESSION['id']){
        if(password_verify($_POST['password'],$user->password)){
            User::updatePassword($db,password_hash($_POST['new_password'],PASSWORD_DEFAULT),$_SESSION['id']);
            header("Location: ../pages/profile.php");
            exit();
        }
        else{
            $_SESSION['message']='Wrong password.';
            header("Location: ../pages/settings.php");
            exit();
        }
    }
    else{
        $_SESSION['message']='Wrong username.';
        header("Location: ../pages/settings.php");
        exit();
    }
}
else{
    $_SESSION['message']='Wrong username.';
    header("Location: ../pages/settings.php");
    exit();
}
?>