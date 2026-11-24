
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

    if (empty($c['nombre'])) {
        $errores['nombre'] = "El nombre es obligatorio";
    }

    if (empty($c['apellidos'])) {
        $errores['apellidos'] = "Los apellidos son obligatorios";
    }

    if ($telefono === '') {
        $errores['telefono'] = "El teléfono es obligatorio";
    } elseif (!ctype_digit($telefono) || strlen($telefono) != 9) {
        $errores['telefono'] = "Teléfono incorrecto";
    }

    if ($email === '') {
        $errores['email'] = "El email es obligatorio";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = "Email no válido";
    }

    return $errores;
}

function pintarFormularioContacto(
    int $i,
    string $emoji,
    array $valores,
    array $errores
): string {

    $campos = [
        'nombre' => 'Nombre',
        'apellidos' => 'Apellidos',
        'telefono' => 'Teléfono',
        'email' => 'Email'
    ];

    $emojiSeguro = htmlspecialchars($emoji, ENT_QUOTES, 'UTF-8');

    $html = "<fieldset>";
    $html .= "<legend>$emojiSeguro</legend>";

    foreach ($campos as $clave => $etiqueta) {

        $valor = htmlspecialchars(
            $valores[$clave] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $html .= "<label>$etiqueta: ";
        $html .= "<input type='text' name='contactos[$i][$clave]' value='$valor'>";
        $html .= "</label>";

        if (!empty($errores[$clave])) {
            $errorSeguro = htmlspecialchars(
                $errores[$clave],
                ENT_QUOTES,
                'UTF-8'
            );

            $html .= "<span style='color:red'>$errorSeguro</span>";
        }

        $html .= "<br>";
    }

    $html .= "</fieldset>";

    return $html;
}
?>
