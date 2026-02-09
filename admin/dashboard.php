<?php
session_start();

/* Accès réservé ADMIN */
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" href="../assets/images/mon_logo.ico" type="image">
</head>
<body>

<nav class="teal">
    <div class="nav-wrapper container">
        <span class="brand-logo">Admin</span>
        <ul class="right">
            <li><?= htmlspecialchars($_SESSION['full_name']) ?></li>
            <li><a href="../logout.php"><i class="material-icons">logout</i></a></li>
        </ul>
    </div>
</nav>

<div class="container" style="margin-top:40px;">
    <h4>Tableau de bord Administrateur</h4>
    <p>Gestion globale de l’application.</p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</body>
</html>
