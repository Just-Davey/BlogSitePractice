<nav>
<?php
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
  if (isset($_SESSION['korisnik'])) {
      echo "<span class='session-span'>" . $_SESSION['korisnik']['username'] . " (" . $_SESSION['korisnik']['role'] . ")</span>";
      echo "<a class='session-link' href='logout.php'> Logout </a>";
  }
  else{
    echo "<a class='session-link' href='login.php'> Login </a>";
    echo "<a class='session-link' href='register.php'> Registrurjte se </a>";
  }
  ?>
    <a href="forma_za_unos.php" class="nav-link"> Kreirajte Članak </a>
    <a href="svi_blogovi.php" class="nav-link"> Pregledajte Članke </a>
</nav>