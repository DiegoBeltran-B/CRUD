<?php
// Importamos las dependencias necesitadas, en este caso la conexion y la clase de usuarios
require_once("../../Modelo/Conexion.php");
require_once("../../Modelo/Clase_Usuarios.php");
 
// Capturamos los datos enviados desde el formulario mediante el metodo POST
$datos = $_POST;
 
// Asignamos los datos capturados a variables individuales
$identificacion = $datos['identificacion_usuario'];
$nombres = $datos['nombres_usuario'];
$apellidos = $datos['apellidos_usuario'];
$telefono = $datos['telefono_usuario'];
$fecha_na = $datos['fecha_na_usuario'];
$correo = $datos['correo_usuario'];
 
// Creamos una instancia de la clase Clase_Usuarios
$objusuarios = new Clase_Usuarios();
 
// Llamamos al metodo Insertar_Usuario para registrar el nuevo usuario y enviamos los parametros necesarios
$resultado = $objusuarios->Modificar_Usuarios($identificacion, $nombres, $apellidos, $telefono, $fecha_na, $correo);
 
?>