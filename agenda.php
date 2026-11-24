<?php
session_start();
include("conexion.php");
include("funciones.php");

if(empty($_SESSION['emojis_mostrados'])){
    header("Location: inicio.php");
    exit();
}

$emojis = $_SESSION['emojis_mostrados'];
$valores =[];
$errores =[];
?>
<body>
    <form action="agenda.php" method="post">
        <?php
        foreach($emojis as $i=> $emoji){
             echo pintarFormularioContacto($i, $emoji, $valores[$i] ?? [], $errores[$i] ?? []);
        }
        ?>
        <button type="submit" name="grabar">Guardar contactos</button>
    </form>
</body>