
<?php

const EMOJIS = [
    "\u{1F600}",
    "\u{1F525}",
    "\u{1F680}",
    "\u{2764}",
    "\u{1F44D}",
    "\u{1F389}",
    "\u{1F4BB}",
    "\u{2B50}",
    "\u{1F355}",
    "\u{1F436}"
];

function emojisDisponibles(int $num): array {
    return array_slice(EMOJIS, 0, $num);
}

function emojiAleatorio(array $emojis): string {
    $indice_aleatorio = array_rand($emojis);
    return $emojis[$indice_aleatorio];
}

function validarContacto(array $c): array {

    $errores = [];

    $nombre = $c['nombre'];
    $apellidos = $c['apellidos'];
    $telefono = $c['telefono'];
    $email = $c['email'];

    if ($nombre == '') {
        $errores['nombre'] = "El nombre es obligatorio";
    }

    if ($apellidos == '') {
        $errores['apellidos'] = "Los apellidos son obligatorios";
    }

    if ($telefono == '') {

        $errores['telefono'] = "El teléfono es obligatorio";

    } elseif (!ctype_digit($telefono) || strlen($telefono) != 9) {//con srtlen cuenta los caracteres

        $errores['telefono'] = "El teléfono debe tener 9 dígitos";

    }

    if ($email == '') {

        $errores['email'] = "El email es obligatorio";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $errores['email'] = "Email no válido";

    }

    return $errores;
}


function pintarFormularioContacto(int $i, string $emoji, array $valores, array $errores): string {
    $campos = [
        'nombre' => 'Nombre',
        'apellidos' => 'Apellidos',
        'telefono' => 'Teléfono',
        'email' => 'Email'
    ];

    $html = "<fieldset><legend>$emoji</legend>";

    foreach ($campos as $clave => $etiqueta) {
        if (isset($valores[$clave])) {
            $valor = $valores[$clave];
        } else {
            $valor = '';
        }

        $html .= "<label>$etiqueta:</label>";
        $html .= "<input type='text' name='contactos[$i][$clave]' value='$valor'>";

        if (isset($errores[$clave])) {
            $html .= "<span style='color:red'>" . $errores[$clave] . "</span>";
        }

        $html .= "<br><br>";
    }

    $html .= "</fieldset>";

    return $html;
}
?>