<?php
// Conexion a la base de datos
require_once("../../Modelo/conexion.php");
require_once("../../Modelo/Clase_Usuarios.php");
 
// Confirmar la eliminacion
if (!isset($_GET['continuar'])) {
 
    // Mostrar cuadro de confirmacion
    echo "
    <script>
        if (confirm('¿Está seguro que desea eliminar este usuario?')) {
            window.location.href = '?continuar=1&ID_USUARIO=" . $_GET['ID_USUARIO'] . "';
        } else {
            alert('Operación cancelada');
            window.location.href = '../../Index.html';
        }
    </script>
    ";
    exit; // Detener aquí para evitar que ejecute sin confirmar
}
 
// Obtener el ID del usuario a eliminar
$id_usuario = $_GET['ID_USUARIO'];
 
// Crear una instancia de la clase Usuarios
$objusuario = new Clase_Usuarios();
 
// Llamar al método para eliminar el usuario y enviamos parametros
$resultado = $objusuario->Eliminar_Usuario($id_usuario);
?>