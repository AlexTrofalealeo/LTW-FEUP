<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/departments_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/ticketsTemplate.php');
    require_once(__DIR__.'/../templates/faqsTemplate.php');
    require_once(__DIR__.'/../database/faqs_class.php');
    try{
        $db = databaseConnection(); 
     } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
    if (isset($_GET['id'])) {
        $ticket_id = $_GET['id'];
    }
    $ticket = Ticket::getLastTicket($db,$ticket_id);
    $messages = Ticket::getMessages($db,$ticket_id);
    $hashtags = Ticket::getHashtags($db, $ticket_id);
 
    drawHeader();
    drawTicketHeader($db,$ticket,$hashtags);
    drawMessages($db,$messages,$ticket);
    drawFooter(); 
?>