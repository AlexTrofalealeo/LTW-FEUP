<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');

$db = databaseConnection();

session_start();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
$user = User::getUser($db,$id);
if($_POST['username']){
    $userByUsername = User::getUserByUsername($db,$_POST['username']);
}
if($_POST['email']){
    $userByEmail = User::getUserByEmail($db,$_POST['email']);
}
if(($userByUsername!=false && $_POST['username']!=$user->username) || ($userByEmail!=false && $_POST['email']!=$user->email)){
    $_SESSION['message']='Username or e-mail already used.';
    header("Location: ../pages/editUser.php?id=".urlencode($user->id));
    exit();
}
else{
    if($_POST['name']!=NULL && $_POST['name']!=$user->name){
        if ( !preg_match ("/^[a-zA-Z\s-]+$/", $_POST['name'])) {
            $_SESSION['message']='Invalid name. You can only use letters, spaces and hyphen.';
            header("Location: ../pages/editUser.php?id=".urlencode($user->id));
            exit();
        }
        User::updateName($db,$_POST['name'],$id);
    }
    if($_POST['username']!=NULL && $_POST['username']!=$user->username && $userByUsername==false){
        if ( !preg_match ("/^[a-zA-Z0-9\s_.]+$/", $_POST['username'])) {
            $_SESSION['message']='Invalid username. You can only use letters, numbers, spaces, periods and underscores.';
            header("Location: ../pages/editUser.php?id=".urlencode($user->id));
            exit();
        }
        User::updateUsername($db,$_POST['username'],$id);
    }
    if($_POST['email']!=NULL && $_POST['email']!=$user->email && $userByEmail==false){
        if ( !preg_match ("/^[a-zA-Z0-9_@.]+$/", $_POST['email'])) {
            $_SESSION['message']='Invalid email.';
            header("Location: ../pages/editUser.php?id=".urlencode($user->id));
            exit();
        }
        User::updateEmail($db,$_POST['email'],$id);
    }
    if($_POST['department']!=NULL && $_POST['department']!=$user->department){
        User::updateDepartment($db,$_POST['department'],$id);
        $subject="Your department was changed.";
        $description="You have been transferred to the '".$_POST['department']."' department.";
        $link="profile.php";
        User::addNotification($db,$id,$subject,$description,$link);
    }
    if($_POST['status']!=NULL && $_POST['status']!=$user->status){
        User::updateStatus($db, $_POST['status'], $id);
        $subject="Your status was changed.";
        if($user->status=='client'){
           $description="You have been promoted to '".$_POST['status']."'."; 
        }
        else if($user->status=='admin'){
            $description="You have been demoted to '".$_POST['status']."'."; 
        }
        else if($user->status=='agent' && $_POST['status']=='admin'){
            $description="You have been promoted to '".$_POST['status']."'."; 
        }
        else if($user->status=='agent' && $_POST['status']=='client'){
            $description="You have been demoted to '".$_POST['status']."'."; 
        }
        $link="profile.php";
        User::addNotification($db,$id,$subject,$description,$link);
    }
}
  
if($_SESSION['id']==$id){
    header("Location: ../pages/profile.php");
    exit();
}
else{
    header("Location: ../pages/user.php?id=".urlencode($id)."");
    exit();
}

?>