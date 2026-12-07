<?php
    require_once(__DIR__.'/../templates/initial.php');

    drawHeader();
?>
  <h2>Login</h2>
  <?php
      session_start();
      if (isset($_SESSION['message'])) {
        echo '<p style="color: red;">' . $_SESSION['message'] . '</p>';
        unset($_SESSION['message']);
      }
    ?>
  <form method="POST" action="../actions/loginCheck.php">
    <label for="username">Username:</label>
    <input class="input" type="text" id="username" name="username" required><br><br>
    <label for="password">Password:</label>
    <input class="input" type="password" id="password" name="password" required><br><br>
    <input type="submit" value="Login" class="button">
  </form>
<?php drawFooter(); ?>