<?php
require_once(__DIR__.'/../database/connection.php');
require_once(__DIR__.'/../database/users_class.php');
require_once(__DIR__.'/../templates/main.php');
?>
<link href="../css/tickets.css" rel="stylesheet">
<?php

try{
    $db = databaseConnection();
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}

drawHeader();?>
    <section class="edition">
    <?php
    if (isset($_SESSION['message'])) {
        echo '<p class="warning">' . $_SESSION['message'] . '</p>';
        unset($_SESSION['message']);
    } ?>
    <h2> Update Password: </h2>
    <form method="POST" action="../actions/passwordChange.php">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username">
        <br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password">
        <br><br>
        <label for="new_password">New password:</label>
        <input type="password" id="new_password" name="new_password">
        <br><br>
        <label for="confirm_password">Confirm new password:</label>
        <input type="password" id="confirm_password" name="confirm_password">
        <br><br>
        <input type="submit" value="Submit" id="submit">
    </form>
    </section>
<?php

drawFooter();
