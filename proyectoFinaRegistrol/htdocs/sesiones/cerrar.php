<?php
session_start();
session_destroy();

// Redirige correctamente sin romper rutas
header("Location: https://registro.gt.tc/formularios/login.php");
exit;
?>
