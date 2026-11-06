<?php
session_start();
include("conexion.php");

$errormsg="";

if(isset($_POST['entrar'])){
    $usuarioIngresado= $_POST['nombre'];
    $claveIngresada = $_POST['pass'];

    $resultado = consultarUsuario($pdo, $usuarioIngresado);

    if($resultado && password_verify($claveIngresada,$resultado['clave'])){
        session_regenerate_id(true); // Este codigo indica que se le asignara un nuevo codigo de sesion al entrar al formulario y que el anterior cuando ingreso a la pagina sera borrado
        $_SESSION['usuario'] = $resultado['nombre'];
        $_SESSION['rol'] =$resultado['rol'];

        if($resultado['rol'] == 0){
            echo "acceso correcto";
        }else{
            echo "acceso admin";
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
        <input type="text" name="pass"><br><br>
        <button type="submit" name="entrar">Entrar</button>
        <button type="submit" name="registro">Registrarse</button>
    </form>

    <p><span style="color: red"><?php echo $errormsg; ?></span></p>
</body>