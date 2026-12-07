<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../database/tickets_class.php');

$db = databaseConnection();

if (isset($_GET['id'])) {
    $ticket_id = $_GET['id'];
}

$ticket = Ticket::getLastTicket($db,$ticket_id);
$hashtags = Ticket::getHashtags($db,$ticket_id);
if($_POST['title']!=NULL && $_POST['title']!=$ticket->title){
    Ticket::updateTitle($db,preg_replace ("/[^a-zA-Z0-9\s]/", '', $_POST['title']),$ticket_id);
}
if($_POST['description']!=NULL && $_POST['description']!=$ticket->description){
    Ticket::updateDescription($db,$_POST['description'],$ticket_id);
}
if($_POST['department']!=NULL && $_POST['department']!=$ticket->department){
    Ticket::updateDepartment($db,$_POST['department'],$ticket_id);
    $subject="The department of your ticket '".$ticket->title."' was changed.";
    $description="Your ticket has been transferred to the '".$_POST['department']."' department.";
    $link="ticket.php?id=".urlencode($ticket_id);
    User::addNotification($db,$ticket->user,$subject,$description,$link);
}
if($_POST['fixer']!=NULL && $_POST['fixer']!=$ticket->fixer){
    Ticket::addState($db, $_POST['fixer'], "Assigned", $ticket_id);
    if($ticket->user!=$_SESSION['id']){
        $subject="The fixer of your ticket '".$ticket->title."' was changed.";
        $description="Your ticket has been transferred to the user '".User::getUsername($db,$_POST['fixer'])."' .";
        $link="ticket.php?id=".urlencode($ticket_id);
        User::addNotification($db,$ticket->user,$subject,$description,$link);
    }
    if($_POST['fixer']!=$_SESSION['id']){
        $subject="The ticket '".$ticket->title."' was assigned to you.";
        $link="ticket.php?id=".urlencode($ticket_id);
        User::addNotification($db,$_POST['fixer'],$subject,NULL,$link);
    }
    $subject="You are no longer responsible for the ticket '".$ticket->title."' .";
    $description="The ticket has been transferred to the user '".User::getUsername($db,$_POST['fixer'])."' .";
    $link="ticket.php?id=".urlencode($ticket_id);
    User::addNotification($db,$ticket->fixer,$subject,$description,$link);
}
if($_POST['fixer']==NULL && $_POST['fixer']!=$ticket->fixer){
    Ticket::addState($db, $_POST['fixer'], "Submitted", $ticket_id);
    $subject="The fixer of your ticket '".$ticket->title."' was removed.";
    $description="Your ticket is waiting to be assigned.";
    $link="ticket.php?id=".urlencode($ticket_id);
    User::addNotification($db,$ticket->user,$subject,$description,$link);
    $subject="You are no longer responsible for the ticket '".$ticket->title."' .";
    $link="ticket.php?id=".urlencode($ticket_id);
    User::addNotification($db,$ticket->fixer,$subject,NULL,$link);
}
if($_POST['priority_level']!=NULL && $_POST['priority_level']!=$ticket->priority){
    Ticket::updatePriority($db,$_POST['priority_level'],$ticket_id);
}

$tags = trim($_POST['hashtags']);
$tags = str_replace(' ', '', $tags);
$tags=explode("#", $tags);
foreach($tags as $t){
    $t=preg_replace ("/[^a-zA-Z]/", '', $t);
    $t=strtolower($t);
    $flag=true;
    foreach($hashtags as $h){
        if($t==$h['hashtag']){
            $flag=false;
            break;
        }
    }
    if($t!=NULL && $flag==true){
        Ticket::addHashtag($db,$t,$ticket_id);
    }
}
foreach($hashtags as $h){
    $removed=true;
    foreach($tags as $t){
        if($h['hashtag']==$t){
            $removed=false;
            break;
        }
    }
    if($removed==true){
        Ticket::removeHashtag($db,$h['hashtag'],$h['ticket_id']);
    }
}


header("Location: ../pages/ticket.php?id=".urlencode($ticket_id)."");
exit();
?>