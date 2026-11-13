<?php
include("conexion.php");

$errormsg= "";
$checkmsg= "";

if(isset($_POST['guardar'])){
    $nuevoUsuario = $_POST['nombre'];
    $nuevaClave = $_POST['pass'];


    if(empty($nuevoUsuario) && empty($nuevaClave)){ // si esta vacio
        $errormsg = "Introduce los datos";

    }else{
            $clave_segura= password_hash($nuevaClave, PASSWORD_DEFAULT);
            $resultado = consultarUsuario($pdo, $nuevoUsuario);

            if($resultado){ // si existe el usuario en la base de datos
                $errormsg = "Usuario ya existe";
            }else{
                $sql= "INSERT INTO usuarios(nombre,clave,rol) values(:usuario, :clave, 0)";
                $stmt= $pdo-> prepare($sql);
                $stmt -> execute([
                    ':usuario' => $nuevoUsuario,
                    'clave' => $clave_segura,
                ]);
                $checkmsg= "Se registro correctamente!";
            }
        }
    }

if(isset($_POST['volver'])){
    header("Location: index.php");
    exit();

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
    <p><span style="color: green"><?php echo $checkmsg; ?></span></p>
</body>