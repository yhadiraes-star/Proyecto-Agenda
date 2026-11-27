<?php

include("conexion.php");
include("funciones.php");
include("seguridad.php");

if(!isset($_SESSION['max_lote']) || !isset($_SESSION['num_emojis'])){
    $sql="SELECT max_lote, num_emojis, max_contactos FROM configuracion WHERE id=1";
    $stmt = $pdo ->prepare($sql);
    $stmt-> execute();
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if($resultado){
        $_SESSION['max_lote'] = $resultado['max_lote'];
        $_SESSION['num_emojis'] = $resultado['num_emojis'];
    }
}

$disponibles= emojisDisponibles($_SESSION['num_emojis']);

if(!isset($_SESSION['emojis_mostrados'])){
    $_SESSION['emojis_mostrados'] = [emojiAleatorio($disponibles)];
}

if(isset($_POST['incrementar'])){
    if(count($_SESSION['emojis_mostrados']) < $_SESSION['num_emojis'] )
    $_SESSION['emojis_mostrados'] []= emojiAleatorio($disponibles);

    if(count($_SESSION['emojis_mostrados']) === $_SESSION['num_emojis'] ){
        header("Location: agenda.php");
        exit();
    }
}
?>
<body>
    <h1>Agenda de contactos</h1>
    <p>Usuario: <?php echo $_SESSION['usuario']?></p><p>Contactos a grabar: <?php echo $_SESSION['max_lote']?> </p>
    
    <?php
        foreach($_SESSION['emojis_mostrados'] as $emojis){
                echo $emojis;
        }
    ?>
    <br><br>
    <form method="post" action="inicio.php">
    <button type="submit" name="incrementar">Incrementar</button>
    <button type="submit" name="grabar">Grabar</button>
    </form>
</body>