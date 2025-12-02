<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Uzimamo vrednosti iz forme
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Pripremljena izjava
    $sql = "SELECT id, username, password, role FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Proveravamo lozinku
        if (password_verify($password, $user['password'])) {
            // Čuvamo podatke u sesiji
            $_SESSION['korisnik'] = [
                'id'       => $user['id'],
                'username' => $user['username'],
                'role'     => $user['role']
            ];

            // Preusmeravamo na početnu
            header("Location: svi_blogovi.php");
            exit;
        } else {
            echo "❌ Pogrešna lozinka!";
        }
    } else {
        echo "❌ Korisnik ne postoji!";
    }

    $stmt->close();
}
?>
    <head>
        <link rel="stylesheet" href="style.css">
        <title>Log in</title>
    </head>

<?php include 'nav_menu.php'?>

<!-- Forma -->
<form method="post" class="login-forma">
    <input type="text" name="username" placeholder="Korisničko ime" required class="login-username">
    <input type="password" name="password" placeholder="Lozinka" required class="login-password">
    <button type="submit" class="login-submit">Prijavi se</button>
</form>