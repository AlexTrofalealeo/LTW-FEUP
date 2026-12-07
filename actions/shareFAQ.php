<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

$db = databaseConnection();

session_start();
if (isset($_GET['id'])) {
    $faq_id = $_GET['id'];
}
if (isset($_GET['ticket'])) {
    $ticket_id = $_GET['ticket'];
}
Ticket::writeMessage($db,$ticket_id,$_SESSION['id'],NULL,$faq_id);

//Send notification to receiver
$ticket=Ticket::getLastTicket($db,$ticket_id);
if($_SESSION['id']==$ticket->user){
    $user_id=$ticket->fixer;
}
else if($_SESSION['id']==$ticket->fixer){
    $user_id=$ticket->user;
}
$subject="You received a message in the ticket '".$ticket->title."'.";
$description="'".User::getUsername($db,$_SESSION['id'])."' sent you a FAQ.";
$link="reply.php?id=".urlencode($ticket_id);
User::addNotification($db, $user_id, $subject, $description, $link);
  
  
header("Location: ../pages/reply.php?id=".urlencode($ticket_id)."");
exit();
?>