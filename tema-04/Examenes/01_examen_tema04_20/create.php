<?php

/*

Controlador; create.php

*/

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';

$titulo =   $_POST('titulo') ?? null;
$fecha_publicacion = $_POST('fecha_publicacion') ?? null;
$autor = $_POST('autor') ?? null;
$categorias = $_POST('categorias') ?? null;
$etiquetas = $_POST('etiquetas') ?? null;
$numero_paginas = $_POST('numero_paginas') ?? null;
$stock = $_POST('stock') ?? null;
$precio = $_POST('precio') ?? null;

include 'views/new.view.php';