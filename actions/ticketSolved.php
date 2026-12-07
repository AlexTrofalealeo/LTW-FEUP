<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

session_start();
$db = databaseConnection();

if (isset($_GET['id'])) {
    $ticket_id = $_GET['id'];
}

Ticket::addState($db, $_SESSION['id'],"Solved", $ticket_id);
$ticket=Ticket::getLastTicket($db,$ticket_id);
$subject="Your ticket '".$ticket->title."' has been resolved.";
$description="All credit to '".User::getUsername($db,$ticket->fixer)."'.";
$link="ticket.php?id=".urlencode($ticket_id);
User::addNotification($db,$ticket->user,$subject,$description,$link);

header("Location: ../pages/assignedTickets.php");
exit();
?>