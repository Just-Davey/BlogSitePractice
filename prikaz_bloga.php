
<html>
    <head>
        <link rel="stylesheet" href="style.css">
        <title>Blogpost</title>
    </head>
    <body>
        <?php include 'nav_menu.php'?>


<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'blog_post.php';
include 'comments.php';

$comments = new Comments($conn);

$blog = new BlogPost($conn);
if (isset($_GET['id'])){
    $id = (int) $_GET['id'];
    $post = $blog->nadjiPoID($id);

    if($post){
        echo "<div class='BlogDiv'>";
        echo "<h1 class='BlogNaslov'>" . htmlspecialchars($post['Naslov']) . "</h1>";
        echo "<img src='" . htmlspecialchars($post['SlikaURL']) . "' alt='Slika' class='BlogImg'>";
        echo "<p class='BlogText'>" . nl2br(htmlspecialchars($post['Tekst'])) . "</p>";
        echo "<p class='BlogAutor'><strong>Autor:</strong> " . htmlspecialchars($post['Autor']) . "</p>";
        echo "<p class='BlogDatum'><strong>Datum:</strong> " . htmlspecialchars($post['Datum']) . "</p>";
        echo "</div>";

        // Dodavanje komentara
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['content'])) {
            if (isset($_SESSION['korisnik'])) {
                $comments->dodajKomentar($id, $_SESSION['korisnik']['id'], $_POST['content']);
                // refresh da se ne šalje isti POST opet
                header("Location: prikaz_bloga.php?id=" . $post['id']);
                exit;
            } else {
                echo "<p class='comment-p'>Morate biti prijavljeni da biste ostavili komentar.</p>";
            }
        }


        $allComments = $comments->prikaziSve($id);

        echo "<div class='comments-section'>";
        echo "<h3 style='text-align:center'>Komentari</h3>";

        // Ako je korisnik ulogovan -> prikaži formu
        if (isset($_SESSION['korisnik'])) {
            echo '<div class="comment-form-div">
                    <form class="comment-form" method="POST">
                        <textarea name="content" class="comment-text-area" placeholder="Unesite komentar"></textarea>
                        <button class="comment-button" type="submit">Pošalji</button>
                    </form>
                  </div>';
        } else {
            echo "<p class='comment-p'>Prijavite se da biste ostavili komentar.</p>";
        }

        // Lista komentara
        echo '<div class="comments-list">';
        if ($allComments && $allComments->num_rows > 0) {
            while ($row = $allComments->fetch_assoc()) {
                echo "<div class='comment'>";
                echo "<strong>" . htmlspecialchars($row['username']) . "</strong>";
                echo "<p>" . nl2br(htmlspecialchars($row['content'])) . "</p>";
                echo "<small>" . $row['created_at'] . "</small>";
                echo "</div>";
            }
        } else {
            echo "<p class='comment-p'>Budite prvi koji ćete komentarisati!</p>";
        }
        echo "</div>"; // end comments-list
        echo "</div>"; // end comments-section


    }
    else{
        echo "Post nije pronadjen :(";
    }
}
    else{
        echo "Izabrali ste nepostojeci ID";
}

?>
    </body>
</html>