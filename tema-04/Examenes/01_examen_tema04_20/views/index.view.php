<!doctype html>
<html lang="es">

<head>
    <!-- Head layout -->
    <?php require_once __DIR__ . '/layout/head.layout.php'; ?>
    <title>Proyecto 4.3 - CRUD Libros - POO Sin Encapsulamiento</title>
</head>

<body>
    <div class="container mt-3">

       <!-- header y menu layout -->
        <?php require_once __DIR__ . '/partials/header.partial.php'; ?>
        <?php require_once __DIR__ . '/partials/menu.partial.php'; ?>


        <main>
            <div class="content">
                <legend>Tabla de libros - POO</legend>

                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col" class="text-end">Id</th>
                            <th scope="col">Título</th>
                            <th scope="col">Publicación</th>
                            <th scope="col">Autor</th>
                            <th scope="col">Categoría</th>
                            <th scope="col">Etiquetas</th>
                            <th scope="col" class="text-end">Páginas</th>
                            <th scope="col" class="text-end">Stock</th>
                            <th scope="col" class="text-end">Precio</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                       <!-- Detalles libros -->
                        <td>
                            <?php foreach ($libros as $indice => $libro): ?>
                            <tr>
                                <th class="text-end"><?= $libro->id ?></th>
                                <th><?= $libro->titulo ?></th>
                                <th><?= $libro->fecha_publicacion ?></th>
                                <th><?= $libro->autor ?></th>
                                <th><?= $libro->categoria ?></th>
                                <th><?= implode(', ', $libro->etiquetas) ?></th>
                                <th class="text-end"><?= $libro->numero_paginas ?></th>
                                <th class="text-end"><?= $libro->stock ?></th>
                                <th class="text-end"><?= $libro->precio ?></th>
                                <th>
                                    <a href="edit.php" class="btn-solid theme-primary"><i class="bi bi-pencil-square"></i></a>
                                    <a href="delete.php" class="btn-solid theme-warning"><i class="bi bi-trash"></i></a>
                                    <a href="show.view.php" class="btn-solid theme-info"><i class="bi bi-eye"></i></a>
                                </th>
                            </tr>
                            
                            <?php endforeach?>
                        </td>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td>Total</td>
                            <!-- mostrar el total de libros en la tabla -->
                            <td><?php echo count($libros); ?></td>

                            <td colspan="9"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </main>

        <!-- footer y js bootstrap layout -->
        <?php require_once __DIR__ .'/partials/footer.partial.php'; ?>
        <?php require_once __DIR__ .'/layout/js_bootstrap.layout.php'; ?>
    </div>
</body>

</html>