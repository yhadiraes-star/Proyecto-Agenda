<?php
session_start();
include("conexion.php");

$errormsg="";

if(isset($_POST['entrar'])){
    $usuario= $_POST['nombre'];
    $clave = $_POST['pass'];


    $resultado = consultarUsuario($pdo, $usuario);

    if($resultado && password_verify($clave,$resultado['clave'])){
        session_regenerate_id(true);
        session_unset();

        $_SESSION['usuario'] = $resultado['nombre'];
        $_SESSION['codigo'] = $resultado['codigo'];
        $_SESSION['rol'] =$resultado['rol'];

        if($resultado['rol'] == 0){

            header("Location: inicio.php");
            exit();
        }else{
            header("Location: admin.php");
            exit();
        }
      
    }else{
        $errormsg = "Accesos incorrectos";
    }
}


if(isset($_POST['registro'])){
    header("Location: registro.php");
    exit();
}


?>
<body>
    <h2>AGENDA DE CONTACTOS</h2>
    <form method="post" action="index.php">
        USUARIO:
        <input type="text" name="nombre"><br><br>
        CLAVE:
        <input type="password" name="pass"><br><br>
        <button type="submit" name="entrar">Entrar</button>
        <button type="submit" name="registro">Registrarse</button>
    </form>

    <p><span style="color: red"><?php echo $errormsg; ?></span></p>
</body>