<?php
session_start();
include 'blog_post.php';

$blog = new BlogPost($conn);
$posts = $blog->prikaziSve();
?>

<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <title>Blogpost</title>
    </head>
    <body>
        <?php include 'nav_menu.php'?>
        <h1 style="text-align: center">Najnoviji Clanci</h1>

        <?php while($row = $posts->fetch_assoc()): ?>
        <div class = "BlogsDiv">
            <h2 class="BlogsNaslov"><?php echo htmlspecialchars($row['Naslov'])?></h2>
            <img src="<?php echo htmlspecialchars($row["SlikaURL"]) ?>" alt="Slika" class="BlogsImg">
            <p class="BlogsText"><?= htmlspecialchars($row['Tekst']) ?></p>
            <p class="BlogsAutor"><?= htmlspecialchars($row['Autor']) ?></p>
            <p class="BlogsDatum"><?= htmlspecialchars($row["Datum"]) ?></p>
            <a class="BlogsLink" href="prikaz_bloga.php?id=<?= urlencode($row['id'])?>"> Otvorite Blog </a>
        </div>
        <?php endwhile; ?>
    </body>
</html>