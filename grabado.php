<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

if (empty($_SESSION['contactos_pendientes'])) {
    header("Location: inicio.php");
    exit();
}

$contactos = $_SESSION['contactos_pendientes'];
$codigo = $_SESSION['codigo'];
$grabados = count($contactos);

$pdo->beginTransaction();

$sql = "INSERT INTO contactos
(codigousu, nombre, apellidos, telefono, email, emoji, fecha)
VALUES (:codigo, :nombre, :apellidos, :telefono, :email, :emoji, NOW())";

$stmt = $pdo->prepare($sql);

foreach ($contactos as $contacto) {

    $stmt->execute([
        ':codigo' => $codigo,
        ':nombre' => $contacto['nombre'],
        ':apellidos' => $contacto['apellidos'],
        ':telefono' => $contacto['telefono'],
        ':email' => $contacto['email'],
        ':emoji' => $contacto['emoji']
    ]);
}

$pdo->commit();

// Borrar los datos del lote
unset($_SESSION['contactos_pendientes']);
unset($_SESSION['emojis_mostrados']);

// Consultar el total
$sql = "SELECT COUNT(*) FROM contactos WHERE codigousu = :codigo";
$stmt = $pdo->prepare($sql);
$stmt->execute([':codigo' => $codigo]);

$total = $stmt->fetchColumn();
?>

<body>

    <h2>Contactos guardados correctamente</h2>

    <p>Bienvenido/a: <?php echo $_SESSION['usuario']; ?></p>

    <p>Contactos grabados en este lote: <?php echo $grabados; ?></p>

    <p>Total de contactos en tu agenda: <?php echo $total; ?></p>

    <a href="inicio.php">Grabar más contactos</a>
    <br><br>

    <a href="totales.php">Ver totales</a>
    <br><br>

    <a href="salir.php">Cerrar sesión</a>

</body>
</html>