<?php

/*

Controlador index.php

*/

require_once __DIR__ .'/class/Libro.php';
require_once __DIR__ .'/class/TablaLibros.php';

    $tabla_libros = new TablaLibros();

$tabla_libros->Tlibros = TablaLibros::addLibros();



$libros = $tabla_libros->Tlibros;

include 'views/index.view.php';