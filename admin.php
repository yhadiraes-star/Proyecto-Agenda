<?php

session_start();
include("conexion.php");

if(isset($_POST['guardar'])){
    $maxLote = (int)$_POST['max-lote'];
    $numEmojis = (int)$_POST['num-emojis'];
    $maxContactos = (int)$_POST['max-contactos'];

    $sql = "UPDATE configuracion SET max_lote=:maxlote, num_emojis=:numemoji,max_contactos=:maxcontacto WHERE id=1";
    $stmt= $pdo ->prepare($sql);
    $stmt -> execute([
        ':maxlote'=>$maxLote,
        ':numemoji'=>$numEmojis,
        ':maxcontacto'=> $maxContactos,
    ]);

    $_SESSION['max_lote'] = $maxLote;
    $_SESSION['num_emojis']= $numEmojis;
    $_SESSION['max_contactos'] =$maxContactos;
    echo "<p>Configuracion guardada!</p>";
}

if(isset($_POST['volver'])){
    header("Location: index.php");
    exit();
}


?>

<body>
    <h3>Panel de Administracion</h3>
    <form action="admin.php" method="post">
     Contactos por lote(3-8):
     <input type="number" name="max-lote"><br>
     Emojis disponibles(4-10):
     <input type="number" name="num-emojis"><br>
     Max. contactos por usuario(10-100):
     <input type="number" name="max-contactos"><br>
    
     <button type="submit" name="guardar">Guardar configuracion</button>
     <button type="submit" name="volver">Volver</button>
</form>
     <table>
        <tr>
            <th>Cod</th>
            <th>Nombre</th>
            <th>Rol</th>
            <th>Contactos</th>
        </tr>
        <?php $sql ="SELECT usuarios.codigo, usuarios.nombre,usuarios.rol,count(contactos.id) AS total_contactos
                        FROM usuarios
                        JOIN contactos ON usuarios.codigo = contactos.codigousu
                        GROUP BY usuarios.codigo, usuarios.nombre";
                $stmt = $pdo ->prepare($sql);
                $stmt-> execute();

                $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                foreach($resultado as $fila){?>
            <td><?php echo $fila['codigo'] ?></td>
            <td><?php echo $fila['nombre'] ?></td>
            <td><?php echo $fila['rol'] ?></td>
            <td><?php echo $fila['total_contactos'] ?></td>
            
        <?php }; ?>
                 
     </table>

     <a href="cerrar.sesion.php">Cerrar sesion</a>
</body>