<link href="../css/tickets.css" rel="stylesheet">
<?php
    function drawTicketsPage(){ ?>
        <h2>Tickets</h2>
        <br>
            <nav id="painel">
                <ul>
                    <li><a href="tickets.php">All Tickets</a></li>
                    <li><a href="createdTickets.php">Created Tickets</a></li>
                    <?php if($_SESSION['status']=="agent" || $_SESSION['status']=="admin"){ ?>
                    <li><a href="assignedTickets.php">Assigned Tickets</a></li>
                    <li><a href="assignTickets.php">Assign Tickets</a></li>
                    <?php } ?>
                </ul>
            </nav>
        <section class="tickets">
    <?php }

    function drawEndTicketsPage(){ ?>
        </section>
    <?php }

    function drawTicketsCreator($db,$departments){ ?>
            <div class='item'>
                <button class='plus'>+</button>
                <div class='create'>
                    <h3>Create new ticket:</h3>
                    <form method="POST" action="../actions/createTicket.php">
                        <label for="title">Title: </label>
                        <input type="text" id="title" name="title" required></input><br><br>
                        <label for="department">Department: </label>
                        <select id="department" name="department">
                            <?php drawDepartments($db,$departments,NULL); ?>
                        </select><br><br>
                        <label for="description">Description: </label><br>
                        <textarea id="description" name="description" rows=7 required></textarea><br><br>
                        <input type="submit" value="Create" class="button">
                    </form>
                </div>
            </div>
<?php
    }

    function drawTickets($db, $tickets,$status){
        foreach($tickets as $t){
            if($status==NULL){
                if($t['status']!="Removed" || $_SESSION['status']!="client" || $_SESSION['id']==$t['user_id']){
                    echo "<div class='item'>";
                    if($t['status']!="Solved" && $t['status']!="Removed" && ($_SESSION['id']==$t['user_id'] || $_SESSION['status']=="agent" || $_SESSION['status']=="admin")){
                        echo "<a href='editTicket.php?id=".urlencode($t["ticket_id"])."'><button class='edit'><img src='../img/edit.png' alt='Edit' height='20' width='20' border='0'></button></a>";  
                    }
                    echo "<a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'><h3>".htmlentities($t["title"])."</h3>";
                    echo "<p><b>Department: </b><i>".htmlentities($t["department"])."</i></p>";
                    echo "<p><b>State: </b><i>".htmlentities($t["status"])."</i></p>";
                    echo "<p><b>Creator: </b><a href='user.php?id=".urlencode($t['user_id'])."'><i>".htmlentities(User::getUsername($db, $t["user_id"]))."</i></a></p>";
                    if($t['fixer_id']){
                            echo "<p><b>Fixer: </b><a href='user.php?id=".urlencode($t['fixer_id'])."'><i>".htmlentities(User::getUsername($db, $t["fixer_id"]))."</i></a></p>"; 
                        }
                    else{
                            echo "<p><b>Fixer: </b>Not assigned</p>";
                    }
                    echo "<p><b>Description:</b><br>".nl2br($t["description"])."</p>";
                    echo "<p id='time'>".htmlentities($t["time"])."</p></a>"."</div>"; 
                }
            }
            else{
                if($t["status"]!="Removed" && $t["status"]!="Solved"){
                    echo "<div class='item'><a href='editTicket.php?id=".urlencode($t["ticket_id"])."'><button class='edit'><img src='../img/edit.png' alt='Edit' height='20' width='20' border='0'></button></a>";
                    echo "<a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'><h3>".htmlentities($t["title"])."</h3>";
                    echo "<p><b>Department: </b><i>".htmlentities($t["department"])."</i></p>";
                    echo "<p><b>State: </b><i>".htmlentities($t["status"])."</i></p>";
                    if($status=="Created"){
                        if($t['fixer_id']){
                            echo "<p><b>Fixer: </b><a href='user.php?id=".urlencode($t['fixer_id'])."'><i>".htmlentities(User::getUsername($db, $t["fixer_id"]))."</i></a></p>";
                        }
                        else{
                            echo "<p><b>Fixer: </b>Not assigned</a></p>";
                        }
                    }
                    else if($status=="Assigned"){
                        echo "<p><b>Creator: </b><a href='user.php?id=".urlencode($t['user_id'])."'><i>".htmlentities(User::getUsername($db, $t["user_id"]))."</i></a></p>"; 
                    }
                    echo "<p><b>Description:</b><br>".nl2br($t["description"])."</p>";
                    echo "<p id='time'>".htmlentities($t["time"])."</p></a>"."</div>";  
                }
            }         
        }
    }

    function drawTicketsToAssign($db, $tickets,$departments){
        echo "<ul class='toassign'>";
        echo "<li><p>Title</p><p>Department</p><p>Fixer</p><p>Priority level</p></li>";
        foreach($tickets as $t){ ?>
            <li>
                <form method='POST' action='../actions/assign.php?id=<?php echo urlencode($t["ticket_id"]); ?>'>
                    <a href='ticket.php?id=<?php echo urlencode($t["ticket_id"]); ?>'><?php echo htmlentities($t["title"]); ?> </a>
                    <select id="department" name="department">
                        <?php drawDepartments($db,$departments,$t["department"]); ?>
                    </select>
                    <select id="fixer" name="fixer">
                        <?php drawUsers($db,$t['department'],NULL); ?>
                    </select>
                    <input type="number" id="priority_level" name="priority_level" min="0" max="10" value="<?php echo $t['priority_level'];?>"></input>
                    <input type="submit" value="Submit" id='submit'>
                </form>
            </li> 
        <?php }
        echo "</ul>";
    }

    function drawDepartments($db,$departments,$department){
        foreach($departments as $d){
            if($d['name']==$department){
                echo "<option value='".$d['name']."' selected>".htmlentities($d['name'])."</option>";
            }
            else{
                echo "<option value='".$d['name']."'>".htmlentities($d['name'])."</option>"; 
            }
        } 
    }

    function drawUsers($db,$department,$user_id){
        $recommended = User::getUsersFromDepartment($db,$department);
        $others = User::getUsersNotFromDepartment($db,$department);
        echo "<option value=''></option>";
        if($recommended!=NULL){
            if($department!=NULL) {echo "<optgroup label='Recommended'>";}
            foreach($recommended as $r){
                if($r['id']==$user_id){
                    echo "<option value='".$r['id']."' selected>".htmlentities($r['username'])."</option>";
                }
                else{
                    echo "<option value='".$r['id']."'>".htmlentities($r['username'])."</option>";
                }
            }
            if($department!=NULL){echo "</optgroup>";}
        }
        if($others!=NULL){
            echo "<optgroup label='Other options'>";
            foreach($others as $o){
                if($o['id']==$user_id){
                    echo "<option value='".$o['id']."' selected>".htmlentities($o['username'])."</option>";
                }
                else{
                    echo "<option value='".$o['id']."'>".htmlentities($o['username'])."</option>";
                }
            }
            echo "</optgroup>";
        }
    }

    function drawTicket($db,$tickets){
        //Action buttons
        echo "<div class='button_header'>";
        if(($_SESSION['id']==$tickets[count($tickets)-1]['fixer_id'] || $_SESSION['id']==$tickets[0]['user_id']) && $tickets[count($tickets)-1]['status']!="Submitted"){
            echo "<a href='reply.php?id=".urlencode($tickets[0]["ticket_id"])."'><button><img src='../img/message.png' alt='Message' height='30' width='30' border='0'></button></a>";
        }
        if($tickets[count($tickets)-1]['status']!="Solved" && $tickets[count($tickets)-1]['status']!="Removed"){
            if($_SESSION['id']==$tickets[0]['user_id'] || $_SESSION['status']=="agent" || $_SESSION['status']=="admin"){
                echo "<a href='editTicket.php?id=".urlencode($tickets[0]["ticket_id"])."'><button><img src='../img/edit.png' alt='Edit' height='30' width='30' border='0'></button></a>";
                echo "<button id='delete'><img src='../img/remove.png' alt='Delete' height='30' width='30' border='0'></button>";
            }
            if($_SESSION['id']==$tickets[count($tickets)-1]['fixer_id']){
                echo "<button id='drop'><img src='../img/drop.png' alt='Drop' height='30' width='30' border='0'></button>";
            }
            if($_SESSION['id']==$tickets[count($tickets)-1]['fixer_id']){
                echo "<a href='../actions/ticketSolved.php?id=".urlencode($tickets[0]["ticket_id"])."'><button><img src='../img/done.png' alt='Message' height='30' width='30' border='0'></button></a>";
            }
        }
        echo "</div>";
        //Ticket states
        echo "<h2>States:</h2><section class='states'>";
        
        foreach($tickets as $ticket){
            echo "<br><div class='ticket_state'><h3>".htmlentities($ticket["status"])."</h3>";
            echo "<p><b>Title: </b>".htmlentities($ticket["title"])."</p>";
            echo "<p><b>Creator: </b><a href='user.php?id=".urlencode($ticket['user_id'])."'>".htmlentities(User::getUsername($db, $ticket["user_id"]))."</a></p>";
            echo "<p><b>Department: </b>".htmlentities($ticket["department"])."</p>";
            if($ticket["status"]!="Submitted"){
                echo "<p><b>Fixer: </b><a href='user.php?id=".urlencode($ticket['fixer_id'])."'>".htmlentities(User::getUsername($db, $ticket["fixer_id"]))."</a></p>";
            }
            echo "<p><b>Priority level: </b>".htmlentities($ticket["priority_level"])."</p>";
            echo "<p><b>Description: </b><br>".htmlentities($ticket["description"])."</p>"; 
            echo "<p id='time'>".htmlentities($ticket["time"])."</p></div>";
            echo "<img src='../img/arrow.png' alt='Arrow' height='150' width='150'>";
        }
        echo "</section>";
        //Menu de confirmação: sempre que uma ação necessite de confirmação para a sua execução
        echo "<section class='confirm_drop'>";
        echo "<p>Are you sure you want to drop this ticket?</p>";
        echo "<a href='../actions/ticketDrop.php?id=".urlencode($tickets[0]['ticket_id'])."'><button class='confirm_button'>Yes</button></a>";
        echo "<a href='ticket.php?id=".urlencode($tickets[0]['ticket_id'])."'><button class='confirm_button'>No</button></a>";
        echo "</section>";
        echo "<section class='confirm_delete'>";
        echo "<p>Are you sure you want to delete this ticket?</p>";
        echo "<a href='../actions/ticketRemove.php?id=".urlencode($tickets[0]['ticket_id'])."'><button class='confirm_button'>Yes</button></a>";
        echo "<a href='ticket.php?id=".urlencode($tickets[0]['ticket_id'])."'><button class='confirm_button'>No</button></a>";
        echo "</section>";
    }

    function drawTicketHeader($db,$ticket,$hashtags){
        echo "<div class='ticket_header'><p>".htmlentities($ticket->title)."</p><p><a href='user.php?id=".urlencode($ticket->user)."'>".htmlentities(User::getUsername($db,$ticket->user))."</a></p><p>".htmlentities($ticket->department)."</p><p>Level: ".htmlentities($ticket->priority)."</p></div>";
        echo "<div class='hashtags'>";
        foreach($hashtags as $h){
            echo "<p>#".htmlentities($h['hashtag'])."</p>";
        }
        echo "</div>";
    }
    
    function drawMessages($db,$messages,$ticket){ 
        echo "<section class='messages'>";
        foreach($messages as $m){
            if($m['sender_id']==$_SESSION['id']){
                echo "<div class='sent'>";
            }
            else{
                echo "<div class='received'>";
            }
            echo "<a href='user.php?id=".urlencode($m['sender_id'])."'><p><b>".htmlentities(User::getUsername($db,$m['sender_id']))."</b></p></a>";
            if($m['message']) echo "<div class='message'><p>".htmlentities($m['message'])."</p>";
            if($m['faq']) drawFAQ($db,$m['faq']);
            echo "<p id='time'>".htmlentities($m['time'])."</p></div></div>";
        }
        if($ticket->status!="Solved" && $ticket->status!="Removed"){ ?>
        <div class="message_bar">
        <form method='POST' action='../actions/message.php?id=<?php echo urlencode($_GET['id']); ?>'>
            <input type="text" id="message" name="message" autocomplete="off"></input>
            <input type="submit" value="Send" id='send'>
            
        </form>
        <?php echo "<a href='FAQs.php?id=".urlencode($_GET['id'])."'><button><img src='../img/faqs.png' alt='Edit' height='30' width='30' border='0'></button></a>"; ?>
        </div>
        <?php } ?>
        </section>
    <?php }
    function drawHashtags($hashtags){
        foreach($hashtags as $h){
            echo "#".htmlentities($h['hashtag'])." ";
        }
    }
    function drawTicketEdit($db,$ticket,$departments,$hashtags){ ?>
        <section class="edition">
        <h2>Edit Ticket:</h2>
        <form method="POST" action="../actions/ticketEdition.php?id=<?php echo urlencode($_GET['id']); ?>">
            <?php if($ticket->user==$_SESSION['id']){ ?>
            <label for="title">Title: </label>
            <input type="text" id="title" name="title" value="<?php echo $ticket->title; ?>"></input><br><br>
            <?php } if(($ticket->status=="Submitted" && ($_SESSION['status']=="agent" || $_SESSION['status']=="admin")) || $_SESSION['id']==$ticket->fixer || ($_SESSION['status']=="agent" && User::getStatus($db,$ticket->fixer)!="agent" && User::getStatus($db,$ticket->fixer)!="admin") || ($_SESSION['status']=="admin" && User::getStatus($db,$ticket->fixer)!="admin")){ ?>
            <label for="department">Department: </label>
            <select id="department" name="department">
                <?php drawDepartments($db,$departments,$ticket->department); ?>
            </select><br><br>
            <label for="fixer">Fixer: </label>
            <select id="fixer" name="fixer">
                <?php drawUsers($db,$ticket->department,$ticket->fixer); ?>
            </select><br><br>
            <label for="priority_level">Priority level: </label>
            <input type="number" id="priority_level" name="priority_level" min="0" max="10" value="<?php echo $ticket->priority;?>"></input><br><br>
            <?php } if($ticket->user==$_SESSION['id']){ ?>
            <label for="description">Description: </label><br>
            <textarea id="description" name="description" rows=7><?php echo $ticket->description; ?></textarea><br><br>
            <?php } ?>
            <label for="hashtags">Hashtags: </label>
            <textarea id="hashtags" name="hashtags" rows=1><?php drawHashtags($hashtags); ?></textarea><br><br>
            <input type="submit" value="Confirm changes" id="submit">
        </form>
        </section>
    <?php }
    function drawSearchBar(){ ?>
        <form method='POST' action='tickets.php' class='search_bar'>
            <input type="text" id="search" name="search"></input>
            <input type="submit" value="Search" id='search_button'>
            <a href='tickets.php'><button id='search_button'>Reset</button></a>
        </form>
    <?php }
?>