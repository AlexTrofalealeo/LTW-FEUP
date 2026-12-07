<link href="../css/profile.css" rel="stylesheet">
<?php
    function drawUsers($db,$users){
        echo "<h2>Users:</h2>";
        echo "<table>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Department</th>
                </tr>";
        foreach($users as $u){
            echo "<tr><td><a href='user.php?id=".urlencode($u['id'])."'>".htmlentities($u["name"])."</a></td><td>".htmlentities($u["username"])."</td><td>".htmlentities($u["status"])."</td><td>".htmlentities($u["department"])."</td></tr>";
        }
        echo "</table>";
    }
    ?>
