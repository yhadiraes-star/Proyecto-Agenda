<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION['rol'] == 1) {
    header("Location: admin.php");
    exit();
}

if ($_SESSION['rol'] == 0) {
    
}
?>