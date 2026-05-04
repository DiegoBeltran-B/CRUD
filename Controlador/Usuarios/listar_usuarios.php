<?php
function Listar_Usuarios()
{
    $objusuarios = new Clase_Usuarios();
    $resultado = $objusuarios->Listar_Usuarios();
 
    if (!isset($resultado)) {
        echo '<h4>No hay usuarios registrados en el sistema.</h4>';
    } else {
        foreach ($resultado as $f) {
            echo '
                <tr>
                    <td>' . $f['ID_USUARIO'] . '</td>
                    <td>' . $f['NOMBRES_USUARIO'] . '</td>
                    <td>' . $f['APELLIDOS_USUARIO'] . '</td>
                    <td>' . $f['TELEFONO_USUARIO'] . '</td>
                    <td>' . $f['FECHA_NA_USUARIO'] . '</td>
                    <td>' . $f['CORREO_USUARIO'] . '</td>
                    <td><a href="../../Vista/Usuarios/Modificar_Usuarios.php?ID_USUARIO=' . $f['ID_USUARIO'] . '" class="btn btn-success">Ver/Editar</a></td>
                    <td><a href="../../Controlador/Usuarios/Eliminar_Usuarios.php?ID_USUARIO=' . $f['ID_USUARIO'] . '" class="btn btn-danger">Eliminar</a></td>
                </tr>
            ';
        }
    }
}
?>
 