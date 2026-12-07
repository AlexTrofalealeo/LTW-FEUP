<?php
    require_once(__DIR__.'/../database/connection.php');
    require_once(__DIR__.'/../database/users_class.php');
    require_once(__DIR__.'/../database/tickets_class.php');
    require_once(__DIR__.'/../database/departments_class.php');
    require_once(__DIR__.'/../templates/main.php');
    require_once(__DIR__.'/../templates/ticketsTemplate.php');
    try{
        $db = databaseConnection(); 
     } catch (PDOException $e){
        echo 'Connection failed: ' . $e->getMessage();
    }
    $id=$_SESSION['id'];
    $tickets = Ticket::getTickets($db);
    if($_POST['search']){
        if(substr($_POST['search'],0,1)=='#'){
            $tickets=Ticket::searchTicketsByHashtag($db,str_replace('#','',$_POST['search']));
        }
        else{
            $tickets=Ticket::searchTickets($db,$_POST['search']);
        }
    }
    
 
    drawHeader();
    drawTicketsPage();
    drawSearchBar();
    drawTickets($db,$tickets,NULL);
    drawEndTicketsPage();
    drawFooter(); 
?>