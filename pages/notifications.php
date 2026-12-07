<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/notificationsTemplate.php');
    try{
        $db = databaseConnection(); 
     } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }

    $notifications = User::getNotifications($db,$_SESSION['id']);
 
    drawHeader();
    drawNotifications($notifications);
    drawFooter(); 
?>