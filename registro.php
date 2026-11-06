<?php
include("conexion.php");

$errormsg= "";

if(isset($_POST['guardar'])){
    $nuevoUsuario = $_POST['nombre'];
    $nuevaClave = $_POST['pass'];

    $resultado = consultarUsuario($pdo,$nuevoUsuario);
    if($resultado){
        $errormsg= "Usuario ya existe";
    }
}


?>
<body>
    <h2>REGISTRO</h2>
    <form method="post" action="registro.php">
        USUARIO:
        <input type="text" name="nombre"><br><br>
        CLAVE:
        <input type="text" name="pass"><br><br>
        <button type="submit" name="guardar">Registrarse</button>
        <button type="submit" name="volver">Volver</button>
    </form>

    <p><span style="color: red"><?php echo $errormsg; ?></span></p>
</body>