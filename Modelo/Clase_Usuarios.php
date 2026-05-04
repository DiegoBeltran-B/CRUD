<?php
class Clase_Usuarios
{
    // Metodo para insertar usuarios
    public function Insertar_Usuario($nombres, $apellidos, $telefono, $fecha_na, $correo, $clave_final)
    {
        // Crear una instancia de la clase conexion
        $objConexion = new conexion();

        // Establecer la conexion
        $conexion = $objConexion->get_conexion();

        // Verificar si el usuario ya existe
        $consulta = "SELECT * FROM usuarios WHERE CORREO_USUARIO = :correo";

        // Preparamos para realizar la consulta
        $stmtConsulta = $conexion->prepare($consulta);

        // Vinculamos el parametro
        $stmtConsulta->bindParam(':correo', $correo);

        // Ejecutamos la consulta
        $stmtConsulta->execute();

        // Verificar si se encontraron resultados
        if ($stmtConsulta->rowCount() > 0) {
            // Si el usuario ya existe indicamos y redireccionamos
            echo "<script>alert('El usuario ya Existe por favor verificar los datos');</script>";
            echo "<script>location.href='../../Index.html';</script>";
        } else {

            // Procedemos a realizar el query para insertar los datos
            $Insert_Usuario = "INSERT INTO usuarios (NOMBRES_USUARIO,APELLIDOS_USUARIO,TELEFONO_USUARIO,FECHA_NA_USUARIO,CORREO_USUARIO,CONTRASEÑA_USUARIO) 
            VALUES (:nombres, :apellidos, :telefono, :fecha_na, :correo, :clave)";

            // Preparar la sentencia a realizar en este caso la insercion
            $stmt = $conexion->prepare($Insert_Usuario);

            // Vincular los parámetros
            $stmt->bindParam(':nombres', $nombres);
            $stmt->bindParam(':apellidos', $apellidos);
            $stmt->bindParam(':telefono', $telefono);
            $stmt->bindParam(':fecha_na', $fecha_na);
            $stmt->bindParam(':correo', $correo);
            $stmt->bindParam(':clave', $clave_final);

            // Ejecutar la sentencia
            if ($stmt->execute()) {
                // Si la inserción fue exitosa
                echo "<script>alert('Usuario Registrado Correctamente.');</script>";
                echo "<script>location.href='../../Index.html';</script>";
            } else {
                // Si hubo un error en la inserción
                echo "<script>alert('El usuario Usuario No se a Registrado Correctamente.');</script>";
                echo "<script>location.href='../../Index.html';</script>";
            }
        }
    }
    public function Listar_Usuarios()
    {
        //inicializamos el array
        $f = null;
        // creamos el objeto de conexion
        $objconexion = new conexion;
        //llamamos el metodo de conexion
        $conexion = $objconexion->get_conexion();
        //realizamos la consulta
        $consultar = "SELECT * FROM usuarios";
        //ejecutamos la consulta
        $result = $conexion->prepare($consultar);
        // Ejecutamos la consulta
        $result->execute();
        //recorremos los resultados
        while ($resultado = $result->fetch()) {
            $f[] = $resultado;
        }
        return $f;
    }

    public function Consultar_Usuario($id_usuario)
    {
        // inicializamos el array
        $f = null;
 
        // creamos el objeto de conexion //
        $objconexion = new conexion;
       
        // llamamos al metodo de conexion
        $conexion = $objconexion->get_conexion();
       
        // realizamos la consulta
        $consultar = "SELECT * FROM usuarios WHERE ID_USUARIO = :id_usuario";
       
        // preparamos la consulta
        $result = $conexion->prepare($consultar);
       
        // vinculamos el parametro
        $result->bindParam(':id_usuario', $id_usuario);
       
        // ejecutamos la consulta
        $result->execute();
 
        // recorremos los resultados
        while ($resultado = $result->fetch()) {
            // vamos almacenando los resultados en el array
            $f[] = $resultado;
        }
        // retornamos el array con los resultados
        return $f;
    }
    public function Modificar_Usuarios($identificacion, $nombres, $apellidos, $telefono, $fecha_na, $correo)
    {
        // Crear una instancia de la clase conexion
        $objConexion = new conexion();
 
        // Establecer la conexion
        $conexion = $objConexion->get_conexion();
 
        // Realizamos la consulta de actualizacion
        $Modificar_Usuario = "UPDATE usuarios
        SET NOMBRES_USUARIO = :nombres, APELLIDOS_USUARIO = :apellidos, TELEFONO_USUARIO = :telefono, FECHA_NA_USUARIO = :fecha_na, CORREO_USUARIO = :correo
        WHERE ID_USUARIO = :identificacion";
 
        // Preparar la sentencia a realizar en este caso la actualizacion
        $stmt = $conexion->prepare($Modificar_Usuario);
 
        // Vincular los parámetros
        $stmt->bindParam(':identificacion', $identificacion);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':fecha_na', $fecha_na);
        $stmt->bindParam(':correo', $correo);
 
        // Ejecutar la sentencia
        if ($stmt->execute()) {
            // Si la actualización fue exitosa
            echo "<script>alert('Usuario Modificado Correctamente.');</script>";
            echo "<script>location.href='../../Index.html';</script>";
        } else {
            // Si hubo un error en la actualización
            echo "<script>alert('El usuario No se a Modificado Correctamente.');</script>";
            echo "<script>location.href='../../Index.html';</script>";
        }
    }
      public function Eliminar_Usuario($id_usuario)
    {
        // Crear una instancia de la clase conexion
        $objConexion = new conexion();
 
        // Establecer la conexion
        $conexion = $objConexion->get_conexion();
 
        // Realizamos la consulta de eliminacion
        $Eliminar_Usuario = "DELETE FROM usuarios WHERE ID_USUARIO = :id_usuario";
 
        // Preparar la sentencia a realizar en este caso la eliminacion
        $stmt = $conexion->prepare($Eliminar_Usuario);
 
        // Vincular el parámetro
        $stmt->bindParam(':id_usuario', $id_usuario);
 
        // Ejecutar la sentencia
        if ($stmt->execute()) {
            // Si la eliminación fue exitosa
            echo "<script>alert('Usuario Eliminado Correctamente.');</script>";
            echo "<script>location.href='../../Index.html';</script>";
        } else {
            // Si hubo un error en la eliminación
            echo "<script>alert('El usuario No se a Eliminado Correctamente.');</script>";
            echo "<script>location.href='../../Index.html';</script>";
        }
    }
}
?>