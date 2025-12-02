<?php
session_start();
include 'blog_post.php';

$blog = new BlogPost($conn);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $naslov = $_POST['naslov'] ?? '';
    $slikaURL = $_POST['slikaURL'] ?? '';
    $tekst = $_POST['tekst'] ?? '';
    $autor = $_SESSION['korisnik']['username'];
    // $autor = $_POST['autor'] ?? '';

    if ($blog->dodajPost($naslov, $slikaURL, $tekst, $autor)) {
        $message = "Post uspešno dodat!";
    } else {
        $message = "Došlo je do greške prilikom dodavanja posta.";
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Dodaj novi blog post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'nav_menu.php'?>
    <div class="BlogDiv" style="max-width: 600px; margin: auto;">
        <?php if (isset($_SESSION['korisnik']) &&  ( $_SESSION['korisnik']['role'] === 'autor' || $_SESSION['korisnik']['role'] === 'admin' )
) : ?>
        <h2 class="BlogNaslov">Dodaj novi blog post</h2>

        <?php if ($message) echo "<p>" . htmlspecialchars($message) . "</p>"; ?>

        <form method="post" action="">
            <label for="naslov">Naslov:</label><br>
            <input type="text" id="naslov" name="naslov" required class="forma-unos"><br>

            <label for="slikaURL">URL slike:</label><br>
            <input type="text" id="slikaURL" name="slikaURL" required class="forma-unos"><br>

            <label for="tekst">Tekst:</label><br>
            <textarea id="tekst" name="tekst" rows="5" required class="forma-unos"></textarea><br>

            <button type="submit" class="BlogsLink">Dodaj post</button>
        </form>
         <?php else : ?>
            <h2 class="BlogNaslov"> Morate se besplatno registrovati kao autor da biste postavili članak</h2>
            <a href="register.php">Registrujte se ovde</a>
        <?php endif ;?>
    </div>
</body>
</html>