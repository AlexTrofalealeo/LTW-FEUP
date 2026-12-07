<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

$db = databaseConnection();

if (isset($_GET['id'])) {
    $ticket_id = $_GET['id'];
}

Ticket::addState($db, NULL,"Removed", $ticket_id);
$ticket=Ticket::getLastTicket($db,$ticket_id);
if($ticket->user!=$_SESSION['id']){
    $subject="Your ticket '".$ticket->title."' has been removed.";
    $link="ticket.php?id=".urlencode($ticket_id);
    User::addNotification($db,$ticket->user,$subject,NULL,$link);
}

header("Location: ../pages/tickets.php");
exit();
?>