<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/faqs_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/faqsTemplate.php');
    try{
        $db = databaseConnection();
    } catch (PDOException $e) {
        echo 'Connection failed: ' . $e->getMessage();
    }
    $faqs=FAQ::getFAQs($db);

    drawHeader();
    drawFAQs($faqs,$_GET['id']);
    if($_SESSION['status']!='client'){
      drawFAQCreator();  
    }
    drawFooter();
?>
    

