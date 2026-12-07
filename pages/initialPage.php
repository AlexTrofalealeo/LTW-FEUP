<?php
    require_once(__DIR__.'/../templates/initial.php');

    drawHeader();
?>
    <header>
        <h1>Ticket Manager</h1>
    </header>
    <section>
        <p><b>Welcome</b>,<br>please login to your account or register.</p>
        <a href="login.php"><button class="button">Login</button></a>
        <a href="register.php"><button class="button">Register</button></a>
        <?php session_set_cookie_params(0, '/', 'www.fe.up.pt', true, true);
        session_start();
        if (isset($_SESSION['message'])) {
            echo '<p style="color: red;">' . $_SESSION['message'] . '</p>';
            unset($_SESSION['message']);
        } ?>
    </section>

<?php drawFooter(); ?>