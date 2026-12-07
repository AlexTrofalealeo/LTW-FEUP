<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/profileTemplate.php');
    require_once(__DIR__.'/../templates/ticketsTemplate.php');

    try{
        $db = databaseConnection(); 
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
    
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
    }
    $user = User::getUser($db, $id);
    $tickets = Ticket::getUserTickets($db,$id);
    $created = Ticket::getCreatedTickets($db,$id);
    $assigned = Ticket::getAssignedTickets($db,$id);
    $solved = Ticket::getSolvedTickets($db,$id);

    drawHeader();
    drawUser($db,$user);
    drawTicketHistory($db,$id,$tickets);
    drawUserStatistics($db,$created,$assigned,$solved);
    drawFooter(); 
?>