<?php
// Importamos las dependencias necesitadas, en este caso la conexion y la clase de usuarios
require_once("../../Modelo/Conexion.php");
require_once("../../Modelo/Clase_Usuarios.php");

// Capturamos los datos enviados desde el formulario mediante el metodo POST
$datos = $_POST;

// Asignamos los datos capturados a variables individuales
$nombres = $datos['nombres'];
$apellidos = $datos['apellidos'];
$telefono = $datos['telefono'];
$fecha_na = $datos['fecha'];
$correo = $datos['correo'];
$contraseña = $datos['password'];
$confirmacion_contraseña = $datos['confirmar'];

// Verificamos que la contraseña y su confirmacion coincidan
if ($contraseña !== $confirmacion_contraseña) {
    // Si no coinciden, mostramos un mensaje de error y redirigimos al formulario de registro
    echo "<script>alert('Las contraseñas no coinciden.');</script>";
    echo "<script>location.href='../../Vista/Usuarios/Registrar_Usuario.php';</script>";
}

// Encriptamos la contraseña utilizando MD5 para mayor seguridad
$clave_final = md5($contraseña);

// Creamos una instancia de la clase Clase_Usuarios
$objusuarios = new Clase_Usuarios();
// Llamamos al metodo Insertar_Usuario para registrar el nuevo usuario y enviamos los parametros necesarios
$resultado = $objusuarios->Insertar_Usuario($nombres, $apellidos, $telefono, $fecha_na, $correo, $clave_final);

?>