<?php
    $host ="localhost";
    $dbname = "agenda";
    $usuario = "root";
    $clave= "";
    
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    try{
        $opciones =[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ];

        $pdo= new PDO($dsn ,"root","", $opciones);
    }catch(PDOException $e){
        echo "Error: no se pudo conectar a la base de datos";
        exit();
    }

    function consultarUsuario($pdo, $usuario){
    $sql= ("SELECT nombre, clave, rol FROM usuarios WHERE nombre=:nom");
    $stmt=$pdo -> prepare($sql);
    $stmt->execute([
        ':nom' => $usuario,
    ]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    return $resultado;
}
    
?>