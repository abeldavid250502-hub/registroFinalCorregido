<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: ../formularios/login.php");
    exit;
}

require "../multiphp/header.php";
?>

<h1>Bienvenido, <?= htmlentities($_SESSION["usuario"]) ?></h1>

<p>Puedes administrar a los usuarios desde el menú superior.</p>

<?php require "../multiphp/footer.php"; ?>
