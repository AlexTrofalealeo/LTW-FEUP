<link href="../css/notifications.css" rel="stylesheet">
<?php 
    function drawnotifications($notifications){ ?>
        <section class="notifications">
            <h2>Notifications:</h2>
            <ul>
                <?php
                foreach($notifications as $n){
                    echo "<a href='../actions/removeNotification.php?id=".urlencode($n['id'])."'><button>X</button></a>";
                    echo "<a href='".$n['link']."'><li><h4>".htmlentities($n['subject'])."</h4>";
                    if($n['description']){
                        echo "<p>".htmlentities($n['description'])."</p>";
                    }
                    else{
                        echo "<br>";
                    }
                    echo "<p id='time'>".htmlentities($n['time'])."</p>";
                    echo "</li></a>";
                }
                ?>
            </ul>
        </section>
    <?php }
?>