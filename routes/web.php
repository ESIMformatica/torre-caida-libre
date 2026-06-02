<?php

use Illuminate\Support\Facades\Route;

Route::get('/torre', function () {

    $titulo = "Drop Tower Extreme";

    $descripcion = "Siente la máxima adrenalina en la atracción más extrema del parque. Sube a gran velocidad y prepárate para una caída inolvidable.";

    // Imagen
    $imagen = asset('img/torre.jpg');

    // Características
    $caracteristicas = [

        "Caídas épicas desde gran altura",

        "Velocidad extrema y adrenalina pura",

        "Vista panorámica increíble",

        "Sistema de seguridad avanzado",

        "Experiencia llena de emoción",

        "Diversión garantizada"

    ];

    // Información
    $informacion = [

        "tipo" => "Juego mecánico extremo",

        "altura" => "80 metros",

        "duracion" => "2 minutos",

        "ubicacion" => "Parque Aventura Extrema",

        "jugadores" => "20 personas por ronda"

    ];

    return view('welcome', compact(

        'titulo',
        'descripcion',
        'imagen',
        'caracteristicas',
        'informacion'

    ));
});