<?php
session_start();
include("conexion.php");

$errormsg="";

function consultarUsuario($pdo, $usuario){
    $sql= ("SELECT nombre, clave, rol FROM usuarios WHERE nombre=:nom");
    $stmt=$pdo -> prepare($sql);
    $stmt->execute([
        ':nom' => $usuario,
    ]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado;
}

if(isset($_POST['entrar'])){
    $usuarioIngresado= $_POST['nombre'];
    $claveIngresada = $_POST['pass'];

    $resultado = consultarUsuario($pdo, $_SESSION['usuario']);

    if($resultado && password_verify($claveIngresada,$resultado['clave'])){
        session_regenerate_id(true);
        $_SESSION['usuario'] = $resultado['usuario'];
        $_SESSION['rol'] =$resultado['rol'];

        if($resultado['rol'] == 0){
            header();
            exit();
        }else{
            header();
            exit();
        }
    }else{
        $errormsg = "Accesos incorrectos";
    }
}



?>
<body>
    <h1>AGENDA DE CONTACTOS</h1>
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