<?php

/* 

    Crear la clase 'Libro' con los siguientes atributos:

id
titulo
fecha_publicacion
autor
categoria
etiquetas
numero_paginas
stock
precio


Categoría: almacenará el índice de la categoría asignada al libro, a partir de un array de categorías predefinidas.
Etiquetas: almacenará un array de etiquetas asignadas al libro. A partir de un array de etiquetas predefinidas, se asignarán al libro las etiquetas que correspondan.

*/

class Libro {
    public int $id;
    public string $titulo;
    public string $fecha_publicacion;
    public string $autor;
    public string $categoria;
    public array $etiquetas;
    public int $numero_paginas;
    public int $stock;
    public int $precio;
    
    public function __construct(int $id,string $titulo,string $fecha_publicacion,string $autor,string $categoria,array $etiquetas,int $numero_paginas,int $stock,int $precio) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha_publicacion = $fecha_publicacion;
        $this->autor = $autor;
        $this->categoria = $categoria;
        $this->etiquetas = $etiquetas;
        $this->numero_paginas = $numero_paginas;
        $this->stock = $stock;
        $this->precio = $precio;
    }

    // Categoría: almacenará el índice de la categoría asignada al libro, a partir de un array de categorías predefinidas.
    public function setCategoria(int $indice) {
        $this->categoria = $indice;
    }

    // Etiquetas: almacenará un array de etiquetas asignadas al libro. A partir de un array de etiquetas predefinidas, se asignarán al libro las etiquetas que correspondan.
    public function setEtiquetas(array $etiquetas) {
        $this->etiquetas = $etiquetas;
    }

}