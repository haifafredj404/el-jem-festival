<?php
session_start();

$erreur = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // Identifiants simples (à sécuriser en vrai)
    if ($username === "admin" && $password === "eljem2025") {
        $_SESSION["connecte"] = true;
        header("Location: admin.php");
        exit;
    } else {
        $erreur = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<form method="post">
  <h2>Connexion Admin</h2>
  <input type="text" name="username" placeholder="Nom d'utilisateur"><br>
  <input type="password" name="password" placeholder="Mot de passe"><br>
  <button type="submit">Connexion</button>
  <p style="color: red"><?= $erreur ?></p>
</form>
