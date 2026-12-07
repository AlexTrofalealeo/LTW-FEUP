<link href="../css/profile.css" rel="stylesheet">
<?php
    function drawUser($db,$user){
        echo "<h2>User Profile</h2>";
        echo "<div class='profile'>";
        echo "<p><b>Name: </b>".htmlentities($user->name)."</p>";
        echo "<p><b>Username: </b>".htmlentities($user->username)."</p>";
        echo "<p><b>E-mail: </b>".htmlentities($user->email)."</p>";
        echo "<p><b>Status: </b>".htmlentities($user->status)."</p>";
        echo "<p><b>Department: </b>".htmlentities($user->department)."</p><br>";
        if(($_SESSION['status']=="agent" && $user->status=="client")|| ($_SESSION['status']=="admin" && $user->status!="admin") || $_SESSION['id']==$user->id){
            echo "<a href='editUser.php?id=".urlencode($user->id)."' class='edit_profile'><img src='../img/edit.png' alt='Edit' height='30' width='30' border='0'></a>";
        }
        echo "</div>";
    }
    function drawTicketHistory($db,$id,$tickets){
        echo "<h3>Ticket history:</h3>
        <table>
            <tr>
                <th>Ticket Title</th>
                <th>Role</th>
                <th>Status</th>
                <th>Time</th>
            </tr>";
            if($tickets==NULL){
                echo "<tr><td colspan='4'>No tickets to show.</td></tr>";
            }
        foreach($tickets as $t){
            echo "<tr><td><a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'>".$t["title"]."</a></td>";
            if($t["fixer_id"]==$id){echo "<td><a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'>Fixer</a></td>";}
            else{echo "<td><a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'>Creator</a></td>";}
            echo "<td><a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'>".$t["status"]."</a></td><td><a class='tick' href='ticket.php?id=".urlencode($t["ticket_id"])."'>".$t["time"]."</a></td></tr>";
        }
        echo "</table>";
    }

    function drawUserStatistics($db,$created,$assigned,$solved){
        echo "<h3>Statistics:</h3>";
        echo "<p><b>Number of created tickets: </b>".htmlentities(count($created))."</p>";
        echo "<p><b>Number of assigned tickets: </b>".htmlentities(count($assigned))."</p>";
        echo "<p><b>Number of tickets solved: </b>".htmlentities(count($solved))."</p>";
        echo "<p><b>Solved tickets ratio: </b>".round((htmlentities(count($solved))*100)/htmlentities(count($assigned)),1)."% (".htmlentities(count($solved))."/".htmlentities(count($assigned)).")</p>";
    }

    function drawUserEdit($db,$user,$departments){ ?>
        <section class="edition">
        <h2>Edit User:</h2>
        <form method="POST" action="../actions/userEdition.php?id=<?php echo urlencode($_GET['id']); ?>">
            <?php if($_SESSION['id']==$user->id){ ?>
            <label for="name">Name: </label>
            <input type="text" id="name" name="name" value="<?php echo htmlentities($user->name); ?>"></input><br><br>
            <label for="username">Username: </label>
            <input type="text" id="username" name="username" value="<?php echo htmlentities($user->username); ?>"></input><br><br>
            <label for="email">Email: </label>
            <input type="email" id="email" name="email" value="<?php echo htmlentities($user->email); ?>"></input><br><br>
            <?php } if($_SESSION['status']=="agent" || $_SESSION['status']=="admin"){ ?>
            <label for="department">Department: </label>
            <select id="department" name="department">
                <?php drawDepartments($db,$departments,$user->department); ?>
            </select><br><br>
            <?php } if($_SESSION['status']=="admin"){ ?>
            <label for="status">Status: </label>
            <select id="status" name="status">
                <?php
                if($user->status=="client"){
                    echo "<option value='client' selected>Client</option>";
                }
                else{
                    echo "<option value='client'>Client</option>";
                }
                if($user->status=="agent"){
                    echo "<option value='agent' selected>Agent</option>";
                }
                else{
                    echo "<option value='agent'>Agent</option>";
                }
                if($user->status=="admin"){
                    echo "<option value='admin' selected>Admin</option>";
                }
                else{
                    echo "<option value='admin'>Admin</option>";
                }
                ?>
            </select><br><br>
            <?php } ?>
            <input type="submit" value="Confirm changes" id="submit">
        </form>
        <?php 
            if (isset($_SESSION['message'])) {
                echo '<p class="warning">' . $_SESSION['message'] . '</p>';
                unset($_SESSION['message']);
            } 
        ?>
        </section>
    <?php }
?>