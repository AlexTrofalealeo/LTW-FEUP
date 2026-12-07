<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/departments_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/ticketsTemplate.php');
    try{
        $db = databaseConnection(); 
     } catch (PDOException $e){
        echo 'Connection failed: ' . $e->getMessage();
    }
    $id=$_SESSION['id']; 
    $tickets = Ticket::getCreatedTickets($db,$id);
    $departments = Department::getDepartments($db);
 
    drawHeader();
    drawTicketsPage();
    drawTickets($db,$tickets,"Created");
    drawTicketsCreator($db,$departments);
    drawEndTicketsPage();
    drawFooter(); 
?>