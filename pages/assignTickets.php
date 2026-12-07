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
    $tickets = Ticket::getNotAssignedTickets($db);
    $departments = Department::getDepartments($db);

    drawHeader();
    drawTicketsPage();
    drawTicketsToAssign($db, $tickets,$departments);
    drawEndTicketsPage();
    drawFooter(); 
?>