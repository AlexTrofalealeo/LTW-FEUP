<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

$db = databaseConnection();

if (isset($_GET['id'])) {
    $ticket_id = $_GET['id'];
}

Ticket::addState($db, NULL,"Submitted", $ticket_id);
$ticket=Ticket::getLastTicket($db,$ticket_id);
$subject="The fixer of your ticket '".$ticket->title."' was removed.";
$description="Your ticket is waiting to be assigned.";
$link="ticket.php?id=".urlencode($ticket_id);
User::addNotification($db,$ticket->user,$subject,$description,$link);

header("Location: ../pages/assignedTickets.php");
exit();
?>