<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

session_start();
$db = databaseConnection();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}

User::deleteNotification($db, $id);
unset($_SESSION['check']);
header("Location: ../pages/notifications.php");
exit();
?>