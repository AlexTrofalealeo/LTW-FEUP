<?php
    function drawTicketsStatus($tickets){
        $total=0;
        $removed=0;
        $active=0;
        $solved=0;
        $submitted=0;
        $assigned=0;
        foreach($tickets as $t){
            $total=$total +1;
            if($t["status"]=="Removed"){
                $removed=$removed+1;
            }
            else if($t["status"]=="Solved"){
                $solved=$solved+1;
            }
            else if($t["status"]=="Submitted"){
                $submitted=$submitted+1;
                $active=$active+1;
            }
            else if($t["status"]=="Assigned"){
                $assigned=$assigned+1;
                $active=$active+1;
            }
        }
        echo "<h3>Tickets:</h3>";
        echo "<p><b>Total number of tickets: </b>".$total."</p>";
        echo "<p><b>Removed tickets: </b>".$removed." (".round(($removed*100)/$total,1)."%)</p>";
        echo "<p><b>Solved tickets: </b>".$solved." (".round(($solved*100)/$total,1)."%)</p>";
        echo "<p><b>Active tickets: </b>".$active." (".round(($active*100)/$total,1)."%)</p>";
        echo "<p><b>Not assigned tickets: </b>".$submitted." (".round(($submitted*100)/$total,1)."%)</p>";
        echo "<p><b>Assigned tickets: </b>".$assigned." (".round(($assigned*100)/$total,1)."%)</p>";
    }

    function drawUsersStatus($users){
        $total=0;
        $client=0;
        $agent=0;
        $admin=0;
        foreach($users as $u){
            $total=$total +1;
            if($u["status"]=="client"){
                $client=$client+1;
            }
            else if($u["status"]=="agent"){
                $agent=$agent+1;
            }
            else if($u["status"]=="admin"){
                $admin=$admin+1;
            }
        }
        echo "<h3>Users:</h3>";
        echo "<p><b>Total number of users: </b>".$total."</p>";
        echo "<p><b>Clients: </b>".$client." (".round(($client*100)/$total,1)."%)</p>";
        echo "<p><b>Agents: </b>".$agent." (".round(($agent*100)/$total,1)."%)</p>";
        echo "<p><b>Admins: </b>".$admin." (".round(($admin*100)/$total,1)."%)</p>";
    }

    function drawTopWorkers($db,$workers){
        echo "<h3>Top 10 users with more assigned tickets: </h3>";
        echo "<ol>";
        foreach($workers as $w){
            echo "<li><a href='user.php?id=".urlencode($w['fixer_id'])."'><b>".htmlentities(User::getUsername($db,$w["fixer_id"])).": </b>".$w["assigned"]." (".round(($w["assigned"]*100)/$w["total"],1)."%)</a></li>";
        }
        echo "</ol>";
    }

    function drawTopCreators($db,$creators){
        echo "<h3>Top 10 users with more created tickets: </h3>";
        echo "<ol>";
        foreach($creators as $c){
            echo "<li><a href='user.php?id=".urlencode($c['user_id'])."'><b>".htmlentities(User::getUsername($db,$c["user_id"])).": </b>".$c["created"]." (".round(($c["created"]*100)/$c["total"],1)."%)</a></li>";
        }
        echo "</ol>";
    }

    function drawTopSolvers($db,$solvers){
        echo "<h3>Top 10 users with more solved tickets: </h3>";
        echo "<ol>";
        foreach($solvers as $s){
            echo "<li><a href='user.php?id=".urlencode($s['fixer_id'])."'><b>".htmlentities(User::getUsername($db,$s["fixer_id"])).": </b>".$s["solved"]."</a></li>";
        }
        echo "</ol>";
    }

    function drawTopEfficientUsers($db,$efficient){
        echo "<h3>Top 10 users with the best solved tickets ratio: </h3>";
        echo "<ol>";
        foreach($efficient as $e){
            if($e['fixer_id']) echo "<li><a href='user.php?id=".urlencode($e['fixer_id'])."'><b>".htmlentities(User::getUsername($db,$e["fixer_id"])).": </b>".round($e["ratio"],1)."% (".($e["done"] ? $e['done'] : '0')."/".$e["total"].")</a></li>";
        }
        echo "</ol>";
    }
?>