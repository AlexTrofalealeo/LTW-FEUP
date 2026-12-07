<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

$db = databaseConnection();

session_start();
if (isset($_GET['id'])) {
    $ticket_id = $_GET['id'];
}
$ticket = Ticket::getLastTicket($db,$ticket_id);
if($_POST['department']!=NULL && $_POST['department']!=$ticket->department){
    Ticket::updateDepartment($db,$_POST['department'],$ticket_id);
}
if($_POST['fixer']!=NULL && $_POST['fixer']!=$ticket->fixer){
    Ticket::addState($db, $_POST['fixer'],"Assigned", $ticket_id);
    if($_POST['fixer']!=$_SESSION){
       $subject="The ticket '".$ticket->title."' was assigned to you.";
        $link="ticket.php?id=".urlencode($ticket_id);
        User::addNotification($db,$_POST['fixer'],$subject,NULL,$link); 
    }
    if($ticket->user!=$_SESSION['id']){
        $subject="Your ticket '".$ticket->title."' was assigned.";
        $description="'".User::getUsername($db,$_POST['fixer'])."' will take care of your ticket.";
        $link="ticket.php?id=".urlencode($ticket_id);
        User::addNotification($db,$ticket->user,$subject,$description,$link);
    } 
}
if($_POST['priority_level']!=NULL && $_POST['priority_level']!=$ticket->priority){
    Ticket::updatePriority($db,$_POST['priority_level'],$ticket_id);
}

header("Location: ../pages/assignTickets.php");
exit();
?>