<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/departments_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/ticketsTemplate.php');
    try{
        $db = databaseConnection();
     } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
    if (isset($_GET['id'])) {
        $ticket_id = $_GET['id'];
    }
    $ticket = Ticket::getLastTicket($db,$ticket_id);
    $departments = Department::getDepartments($db);
    $hashtags = Ticket::getHashtags($db, $ticket_id);
 
    drawHeader();
    drawTicketEdit($db,$ticket,$departments,$hashtags);
    drawFooter();
?>