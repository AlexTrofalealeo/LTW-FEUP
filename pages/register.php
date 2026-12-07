<?php
    require_once(__DIR__.'/../templates/initial.php');

    drawHeader();
?>
  <h2>Register</h2>
  <?php
      session_start();
      if (isset($_SESSION['message'])) {
        echo '<p style="color: red;">' . $_SESSION['message'] . '</p>';
        unset($_SESSION['message']);
      }
    ?>
  <form method="POST" action="../actions/registerCheck.php">
    <label for="name">Name:</label>
    <input class="input" type="text" id="name" name="name" required><br><br>
    <label for="username">Username:</label>
    <input class="input" type="text" id="username" name="username" required><br><br>
    <label for="email">Email:</label>
    <input class="input" type="email" id="email" name="email" required><br><br>
    <label for="password">Password:</label>
    <input class="input" type="password" id="password" name="password" required><br><br>
    <input type="submit" value="Register" class="button">
  </form>
<?php drawFooter(); ?>