<?php
session_start();
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    $allowed_roles = ['citalac', 'autor', 'admin'];
    if (!in_array($role, $allowed_roles)) {
        $role = 'citalac';
}

    // 1. Provera da li korisničko ime već postoji
    $sql = "SELECT id FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "❌ Korisničko ime je zauzeto, izaberi drugo.";
    } else {
        // 2. Hash lozinke
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 3. Ubacivanje novog korisnika
        $insert = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($insert);
        $stmt_insert->bind_param("sss", $username, $hashed_password, $role);

        if ($stmt_insert->execute()) {
            // 4. Kreiranje sesije za novog korisnika
            $_SESSION['korisnik'] = [
                'id'       => $stmt_insert->insert_id,
                'username' => $username,
                'role'     => $role
            ];

            header("Location: svi_blogovi.php");
            exit;
        } else {
            echo "❌ Greška pri registraciji!";
        }

        $stmt_insert->close();
    }

    $stmt->close();
}
?>

    <head>
        <link rel="stylesheet" href="style.css">
        <title>Blogpost</title>
    </head>

<?php include 'nav_menu.php'?>
<form method="post" class="login-forma">
    <input type="text" name="username" placeholder="Korisničko ime" required class="login-username">
    <input type="password" name="password" placeholder="Lozinka" required class="login-password">
    <select name="role" required class="login-role">
        <option value="citalac">Čitalac</option>
        <option value="autor">Autor</option>
    </select>
    <button type="submit" class="login-submit">Registruj se</button>
</form>