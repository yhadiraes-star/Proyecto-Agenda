<?php
session_start();
include("conexion.php");

$verimsg= "";
$errormsg= "";
if(isset($_POST['registro'])){
    $nombre= $_POST['nombre'];
    $clave=$_POST['pass'];

    if(empty($_POST['nombre']) || empty($_POST['nombre'])){
        echo "Debe rellenar todos los campo";
    }else{
        $resultado = consultarUsuario($pdo,$nombre);
            if($resultado){
                $errormsg= "Usted ya esta registrado";
            }else{
                $claveSegura = password_hash($clave,PASSWORD_DEFAULT);
                $sql= "INSERT INTO usuarios(nombre, clave, rol) values(:nom,:clave,0)";
                $stmt= $pdo -> prepare($sql);
                $stmt -> execute([
                    ':nom'=> $nombre,
                    ':clave' => $claveSegura,
                ]);
                $verimsg= "Se registro correctamente";
            }
    }
}

if(isset($_POST['volver'])){
    header("Location: index.php");
    exit();
}
?>
<body>
    <h1>REGISTRO</h1>
    <form method="post" action="registro.php">
        USUARIO:
        <input type="text" name="nombre"><br><br>
        CLAVE:
        <input type="text" name="pass"><br><br>
        <button type="submit" name="registro">Registrarse</button>
        <button type="submit" name="volver">Volver</button>
    </form>

    <p><span style="color: red"><?php echo $errormsg; ?></span></p>
    <p><span style="color: green"><?php echo $verimsg; ?></span></p>
</body>