<link href="../css/faqs.css" rel="stylesheet">
<?php
    function drawFAQCreator(){ ?>
        <h3>Create new FAQ:</h3>
        <div class="faqs">
        <form method="POST" action="../actions/createFAQ.php">
            <div id="title">
            <label for="title">Title: </label>
            <input type="text" name="title" required></input><br><br>
            </div>
            <div id="text">
            <label for="text">Description: </label><br>
            <textarea name="text" rows=7 required></textarea><br><br>
            </div>
            <input type="submit" value="Create" id="submit">
        </form>
        </div>
    <?php }
    function drawFAQs($faq,$share){ ?>
        <h2>FAQs:</h2>
        <div class="faqs">
        <ul>
            <?php
            foreach($faq as $f){
                if($share!=NULL) echo "<a href='../actions/shareFAQ.php?id=".urlencode($f['faq_id'])."&ticket=".urlencode($share)."'><button><img src='../img/share.png' alt='Edit' height='25' width='25' border='0'></button></a>";
                echo "<li><h4>".htmlentities($f['faq_title'])."</h4>";
                echo "<p>".$f['faq_text']."</p>";
                echo "</li>";
            }
            ?>
        </ul>
        </div>
        <br>
    <?php }
    function drawFAQ($db,$id){ 
        $faq=FAQ::getFAQ($db,$id);
            echo "<div class='faq'><h4>".htmlentities($faq->title)."</h4>";
            echo "<p>".$faq->text."</p>";
    }
?>