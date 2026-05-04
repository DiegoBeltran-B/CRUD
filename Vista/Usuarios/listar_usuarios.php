<?php
require_once("../../Modelo/conexion.php");
require_once("../../Modelo/Clase_Usuarios.php");
require_once("../../Controlador/Usuarios/Listar_Usuarios.php");
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
 
<body>
    <div class="container mt-5">
        <div class="card shadow-sm">
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Identificacion</th>
                        <th scope="col">Nombres</th>
                        <th scope="col">Apellidos</th>
                        <th scope="col">Telefono</th>
                        <th scope="col">Fecha Nacimiento</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Ver / Editar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        Listar_Usuarios();
                    ?>
                </tbody>
            </table>
        </div>
        <a href="../../index.html" class="btn btn-danger">Volver</a>
    </div>
 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
 
</html>
 