<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/faqs_class.php');
// Create connection
$db = databaseConnection();
session_start();
// Process form data
FAQ::createFAQ($db, $_POST['title'], $_POST['text']);

header("Location: ../pages/FAQs.php");
exit();
?>