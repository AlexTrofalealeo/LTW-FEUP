<link href="../css/departments.css" rel="stylesheet">

<?php
function drawDepartments($db, $departments){
    ?><section class="departments"><?php
    echo "<h2>Departments:</h2>";
        
    foreach ($departments as $d) {
        echo "<table>";
        if($d['name']==NULL) continue;
        echo "<tr id='department'>";
        echo "<th colspan='3'>".$d['name']."</th>";
        echo "</tr>";
        echo "<tr id='element'>";
        echo "<th colspan='3'>Users</th>";
        echo "</tr>";
        $users=User::getUsersByDepartment($db,$d['name']);
        if($users==NULL){
            echo "<tr><td colspan='3'>There are no users in this department</td></tr>";
        }
        else{
            echo "<tr id='subHeader'>";
            echo "<th>Name</th><th>Username</th><th>Status</th>";
            echo "</tr>";
            foreach($users as $u){
                echo "<tr>";
                echo "<td><a href='user.php?id=".urlencode($u['id'])."'>".htmlentities($u["name"])."</a></td>
                    <td><a href='user.php?id=".urlencode($u['id'])."'>".htmlentities($u["username"])."</a></td>
                    <td>".htmlentities($u["status"])."</td>";
                echo "</tr>";
            }
        }
        echo "<th colspan='3' id='element'>Tickets</th>";
        echo "</tr>";
        $tickets=Ticket::getTicketsFromDepartment($db,$d['name']);
        if($tickets==NULL){
            echo "<tr><td colspan='3'>There are no tickets in this department</td></tr>";
        }
        else{
            echo "<tr id='subHeader'>";
            echo "<th>Title</th><th>Creator</th><th>Status</th>";
            echo "</tr>";
            foreach($tickets as $t){
                echo "<tr>";
                echo "<td><a href='ticket.php?id=".urlencode($t['ticket_id'])."'>".htmlentities($t["title"])."</a></td>
                    <td><a href='user.php?id=".urlencode($t['user_id'])."'>".htmlentities(User::getUsername($db, $t["user_id"]))."</a></td>
                    <td>".htmlentities($t["status"])."</td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    }
    echo "<table>";
        echo "<tr id='department'>";
        echo "<th colspan='3'>Without department</th>";
        echo "</tr>";
        echo "<tr id='element'>";
        echo "<th colspan='3'>Users</th>";
        echo "</tr>";
        $users=User::getUsersByDepartment($db,NULL);
        if($users==NULL){
            echo "<tr><td colspan='3'>There are no users in this department</td></tr>";
        }
        else{
            echo "<tr id='subHeader'>";
            echo "<th>Name</th><th>Username</th><th>Status</th>";
            echo "</tr>";
            foreach($users as $u){
                echo "<tr>";
                echo "<td><a href='user.php?id=".urlencode($u['id'])."'>".htmlentities($u["name"])."</a></td>
                    <td><a href='user.php?id=".urlencode($u['id'])."'>".htmlentities($u["username"])."</a></td>
                    <td>".htmlentities($u["status"])."</td>";
                echo "</tr>";
            }
        }
        echo "<th colspan='3' id='element'>Tickets</th>";
        echo "</tr>";
        $tickets=Ticket::getTicketsFromDepartment($db,'');
        if($tickets==NULL){
            echo "<tr><td colspan='3'>There are no tickets in this department</td></tr>";
        }
        else{
            echo "<tr id='subHeader'>";
            echo "<th>Title</th><th>Creator</th><th>Status</th>";
            echo "</tr>";
            foreach($tickets as $t){
                echo "<tr>";
                echo "<td><a href='ticket.php?id=".urlencode($t['ticket_id'])."'>".htmlentities($t["title"])."</a></td>
                    <td><a href='user.php?id=".urlencode($t['user_id'])."'>".htmlentities(User::getUsername($db, $t["user_id"]))."</a></td>
                    <td>".htmlentities($t["status"])."</td>";
                echo "</tr>";
            }
        }
        echo "</table>";
   
    ?>
    </section>
    <?php
}
function drawDepartmentCreator(){ ?>
    <div class='new_department'>
        <div class='create'>
            <h3>Create new Department:</h3>
            <form method="post" action="../actions/createDepartment.php">
                <label for="name">Name: </label>
                <input type="text" id="name" name="name" required></input>
                <input type="submit" value="+" class="button">
            </form>
        </div>
    </div>
    <?php
}
?>

