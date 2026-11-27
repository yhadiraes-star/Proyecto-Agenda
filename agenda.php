```php
<?php
session_start();
include("conexion.php");
include("funciones.php");

if (!isset($_SESSION['emojis_mostrados']) || empty($_SESSION['emojis_mostrados'])) {
    header("Location: inicio.php");
    exit();
}

$emojis = $_SESSION['emojis_mostrados'];

// Crear los arrays si todavía no existen
if (!isset($_SESSION['valores'])) {
    $_SESSION['valores'] = [];
}

if (!isset($_SESSION['errores'])) {
    $_SESSION['errores'] = [];
}

$valores = $_SESSION['valores'];
$errores = $_SESSION['errores'];
$contactosValidos = [];

if (isset($_POST['grabar'])) {

    $contactos = $_POST['contactos'];

    foreach ($emojis as $i => $emoji) {

        if (isset($contactos[$i])) {
            $contacto = $contactos[$i];
        } else {
            $contacto = [];
        }

        if (!is_array($contacto)) {
            $contacto = [];
        }

        $valores[$i] = $contacto;
        $errores[$i] = validarContacto($contacto);

        if (empty($errores[$i])) {
            $contacto['emoji'] = $emoji;
            $contactosValidos[$i] = $contacto;
        }
    }

    // Guardar valores y errores en la sesión
    $_SESSION['valores'] = $valores;
    $_SESSION['errores'] = $errores;

    // Comprobar si hay errores
    $hayErrores = false;

    foreach ($errores as $error) {
        if (!empty($error)) {
            $hayErrores = true;
            break;
        }
    }

    // Si todos son correctos, guardar en sesión
    if (!$hayErrores) {

        $_SESSION['contactos_pendientes'] = [];

        foreach ($emojis as $i => $emoji) {
            $_SESSION['contactos_pendientes'][] = [
                'nombre' => $valores[$i]['nombre'],
                'apellidos' => $valores[$i]['apellidos'],
                'telefono' => $valores[$i]['telefono'],
                'email' => $valores[$i]['email'],
                'emoji' => $emoji
            ];
        }

        unset($_SESSION['VALORES']);
        unset($_SESSION['ERRORES']);

        header("Location: grabado.php");
        exit();
    }
}
?>

<body>

    <h2>Bienvenid@: <?php echo $_SESSION['usuario']; ?></h2>

    <form action="agenda.php" method="post">

        <?php
        foreach ($emojis as $i => $emoji) {

            if (isset($valores[$i])) {
                $valor = $valores[$i];
            } else {
                $valor = [];
            }

            if (isset($errores[$i])) {
                $error = $errores[$i];
            } else {
                $error = [];
            }

            echo pintarFormularioContacto(
                $i,
                $emoji,
                $valor,
                $error
            );
        }
        ?>

        <button type="submit" name="grabar">Guardar contactos</button>

    </form>

</body>
```