<?php
    session_start();
    if (!isset($_SESSION['id'])){
        $_SESSION['message']='You are not logged in.';
        die(header('Location: initialPage.php'));
    } 
    function drawHeader(){ ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="../css/layout.css" rel="stylesheet">
        <script src="../javascript/option.js" defer></script>
        <title>Ticket Manager</title>
    </head>
    <body>
        <header>
            <div>
                <img src="../img/logo.png" alt="Logo" width="60" height="60">
                <h1>Ticket Manager</h1>
            </div>
            <nav id="menu">
                <ul>
                <li><a href="information.php">Information</a></li>
                <li><a href="FAQs.php">FAQs</a></li>
                </ul>
            </nav>
        </header>
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="profile.php"><img src="../img/profile.png" alt="Profile" width="22" height="22">Profile</a></li>
                    <li><a href="tickets.php"><img src="../img/tickets.png" alt="Tickets" width="22" height="22">Tickets</a></li>
                    <li><a href="departments.php"><img src="../img/department.png" alt="Departments" width="22" height="22">Departments</a></li>
                    <li><a href="users.php"><img src="../img/users.png" alt="Users" width="22" height="22">Users</a></li>
                    <li><a href="notifications.php"><img src="../img/notifications.png" alt="Notifications" width="22" height="22">Notifications <?php echo "(".count(User::getNotifications(databaseConnection(),$_SESSION['id'])).")"; ?></a></li>
                    <li><a href="statistics.php"><img src="../img/statistics.png" alt="Statistics" width="22" height="22">Statistics</a></li>
                    <li><a href="settings.php"><img src="../img/settings.png" alt="Settings" width="22" height="22">Settings</a></li>
                    <li id='logout'><a><img src="../img/logout.png" alt="Logout" width="22" height="22">Logout</a></li>
                </ul>
            </nav> 
        </aside>
        <?php
        echo "<div class='blur'></div>";
        echo "<section class='confirm_logout'>";
        echo "<p>Are you sure you want to logout?</p>";
        echo "<a href='../actions/logout.php'><button class='confirm_button'>Yes</button></a>";
        echo "<a href=''><button class='confirm_button'>No</button></a>";
        echo "</section>";
        ?>
        <main>
<?php } 
    function drawFooter(){ ?>
    </main>
    <footer>
        <p>&copy; Ticket Manager, 2023</p>
    </footer>
</body>
</html>
<?php } 

?>