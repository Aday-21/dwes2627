<?php

/* 

Atributos de la clase:

Tlibros: array de objetos de la clase 'Libro'.
Metodos de la clase:

constructor: inicializa el array de libros.
create(): recibe un objeto de tipo 'Libro' y lo agrega al array de libros.
read(): devuelve el libro de la posición indicada en el array de libros.
update(): recibe un objeto de tipo 'Libro' y la posición en el array de libros, y actualiza el libro en esa posición.
delete(): recibe la posición en el array de libros y elimina el libro en esa posición.
addLibros(): actualiza el array de libros con la menos 5 libros de ejemplo, con datos ficticios.
getCategorias(): devuelve un array con las categorías predefinidas. Ha de ser de tipo estático.
getEtiquetas(): devuelve un array con las etiquetas predefinidas. Ha de ser de tipo estático.
getIndiceById(): recibe un id y devuelve el índice del libro en el array de libros, si no lo encuentra devuelve null.
indice_etiquetas_a_nombres(): recibe un array de índices de etiquetas y devuelve un array con los nombres de las etiquetas correspondientes.

*/

require_once __DIR__ . '/Libro.php';

class TablaLibros {

    public $Tlibros;

    public function __construct() {
        $this->Tlibros = [];
    }

    // Añadir libro
    public function create(Libro $libro): void{
        $this->Tlibros[] = $libro;
    }

    // Leer libro
    public function read(int $indice) : ?Libro {
        if (isset($this->Tlibros[$indice])) {
            return $this->Tlibros[$indice];
        }
        return null;
    }

    // Actualizar libro
    public function update(int $indice, Libro $libro): void{
        if (isset($this->Tlibros[$indice])) {
            $this->Tlibros[$indice] = $libro;
        }
    }

    //Eliminar libro
    public function delete(int $indice) {
        if (isset($this->Tlibros[$indice])) {
            unset($this->Tlibros[$indice]);
            $this->Tlibros = array_values($this->Tlibros); // Reindexar el array
        }
    }

    public static function addLibros() : array {
        $libro1 = new Libro(1, "El Quijote", "1605-01-16", "Miguel de Cervantes", 0, [0, 1], 863, 10, 19.99);
        $libro2 = new Libro(2, "Cien Años de Soledad", "1967-05-30", "Gabriel García Márquez", 1, [2], 417, 5, 14.99);
        $libro3 = new Libro(3, "1984", "1949-06-08", "George Orwell", 2, [3], 328, 8, 12.99);
        $libro4 = new Libro(4, "El Principito", "1943-04-06", "Antoine de Saint-Exupéry", 3, [4], 96, 15, 9.99);
        $libro5 = new Libro(5, "La Sombra del Viento", "2001-04-12", "Carlos Ruiz Zafón", 4, [5], 565, 7, 17.99);

        $tabla_libros = new TablaLibros();
        $tabla_libros->create($libro1);
        $tabla_libros->create($libro2);
        $tabla_libros->create($libro3);
        $tabla_libros->create($libro4);
        $tabla_libros->create($libro5);
        return $tabla_libros->Tlibros;
    }

    public static function getCategorias() {
        return [
            0 => "Novela",
            1 => "Ciencia Ficción",
            2 => "Fantasía",
            3 => "Infantil",
            4 => "Misterio",
            5 => "Romance"
        ];
    }

    public static function getEtiquetas() {
        return [
            0 => "Clásico",
            1 => "Literatura Española",
            2 => "Realismo Mágico",
            3 => "Distopía",
            4 => "Aventura",
            5 => "Thriller"
        ];
    }

    public function getIndiceById(int $id) {
        foreach ($this->Tlibros as $indice => $libro) {
            if ($libro->id === $id) {
                return $indice;
            }
        }
        return null;
    }

    public function indice_etiquetas_a_nombres(){}
}