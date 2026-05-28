<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mensaje = htmlspecialchars($_POST['mensaje']);
    $nombre = htmlspecialchars($_POST['nombre']);
    $email = htmlspecialchars($_POST['email']);
    $telefono = htmlspecialchars($_POST['telefono']);

    // Validación simple
    if (empty($nombre) || empty($email)) {
        echo "Por favor completa los campos obligatorios.";
        exit;
    }

    // Configuración del correo
    $destinatario = "elpopocatepel765@gmail.com";
    $asunto = "Nuevo mensaje de contacto";

    $contenido = "Nombre: $nombre\n";
    $contenido .= "Email: $email\n";
    $contenido .= "Teléfono: $telefono\n";
    $contenido .= "Mensaje: $mensaje\n";

    $headers = "From: $email";

    if (mail($destinatario, $asunto, $contenido, $headers)) {
        echo "Mensaje enviado correctamente.";
    } else {
        echo "Error al enviar el mensaje.";
    }
}

?>