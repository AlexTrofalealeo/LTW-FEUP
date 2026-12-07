<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/departments_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/statisticsTemplate.php');
    try{
        $db = databaseConnection(); 
     } catch (PDOException $e){
        echo 'Connection failed: ' . $e->getMessage();
    }
    $id=$_SESSION['id']; 
    $tickets = Ticket::getTickets($db);
    $users = User::getUsers($db);
    $workers = Ticket::getAssignedTicketsByUser($db);
    $creators = Ticket::getCreatedTicketsByUser($db);
    $solvers = User::getUsersWithMoreSolvedTickets($db);
    $efficient = User::getMostEfficientUsers($db);
 
    drawHeader();?>
    <h2>Statistics</h2>
    <?php 
    drawTicketsStatus($tickets);
    drawUsersStatus($users);
    drawTopWorkers($db,$workers);
    drawTopCreators($db,$creators);
    drawTopSolvers($db,$solvers);
    drawTopEfficientUsers($db,$efficient);
    drawFooter(); 
?>