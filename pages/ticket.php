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
    $tickets = Ticket::getTicket($db,$ticket_id);
    $ticket = Ticket::getLastTicket($db,$ticket_id);
    $hashtags = Ticket::getHashtags($db, $ticket_id);
 
    drawHeader();
    drawTicketHeader($db,$ticket,$hashtags);
    drawTicket($db,$tickets);
    drawFooter(); 
?>