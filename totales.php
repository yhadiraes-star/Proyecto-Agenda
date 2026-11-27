<?php
include("seguridad.php");
include("conexion.php");

$sql = "SELECT usuarios.codigo, usuarios.nombre,
COUNT(contactos.id) AS cantidad,
MAX(contactos.fecha) AS ultimo
FROM usuarios
LEFT JOIN contactos ON usuarios.codigo = contactos.codigousu
GROUP BY usuarios.codigo, usuarios.nombre
ORDER BY cantidad DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcular total de contactos
$total = 0;

foreach ($usuarios as $usuario) {
    $total += $usuario['cantidad'];
}

// Buscar el máximo de contactos
$maximo = 0;

foreach ($usuarios as $usuario) {
    if ($usuario['cantidad'] > $maximo) {
        $maximo = $usuario['cantidad'];
    }
}
?>

    <style>
        table {
            border: 1px solid black;
        }

        td, th {
            border: 1px solid black;
            padding: 5px;
        }

        .barra {
            background-color: blue;
            height: 15px;
        }

        .actual {
            background-color: yellow;
        }
    </style>
</head>

<body>

<h2>Totales de contactos</h2>

<p>Usuario: <?php echo $_SESSION['usuario']; ?></p>

<table>

<tr>
    <th>Codigo</th>
    <th>Nombre</th>
    <th>Contactos</th>
    <th>Porcentaje</th>
    <th>Ultimo alta</th>
    <th>Grafica</th>
</tr>

<?php
foreach ($usuarios as $usuario) {

    if ($total > 0) {
        $porcentaje = ($usuario['cantidad'] / $total) * 100;
    } else {
        $porcentaje = 0;
    }

    if ($maximo > 0) {
        $ancho = ($usuario['cantidad'] / $maximo) * 100;
    } else {
        $ancho = 0;
    }

    $clase = "";

    if ($usuario['codigo'] == $_SESSION['codigo']) {
        $clase = "actual";
    }
?>

<tr class="<?php echo $clase; ?>">

    <td><?php echo $usuario['codigo']; ?></td>

    <td><?php echo $usuario['nombre']; ?></td>

    <td><?php echo $usuario['cantidad']; ?></td>

    <td><?php echo number_format($porcentaje, 1); ?>%</td>

    <td><?php echo $usuario['ultimo']; ?></td>

    <td>
        <div class="barra" style="width: <?php echo $ancho; ?>px;"></div>
    </td>

</tr>

<?php } ?>

</table>

<br>

<a href="inicio.php">Grabar más contactos</a>

<br><br>

<a href="salir.php">Cerrar sesión</a>

</body>
</html>