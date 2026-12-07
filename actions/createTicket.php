<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/tickets_class.php');
// Create connection
$db = databaseConnection();
session_start();
// Process form data
Ticket::createTicket($db, $_SESSION['id'], preg_replace ("/[^a-zA-Z0-9\s]/", '', $_POST['title']), $_POST['description'], $_POST['department']);

header("Location: ../pages/createdTickets.php");
exit();
?>