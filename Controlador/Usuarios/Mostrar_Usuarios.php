<?php
function informacionUsuario()
{
    $id_usuario = $_GET['ID_USUARIO'];
    $objusuario = new Clase_Usuarios();
    $resultado = $objusuario->Consultar_Usuario($id_usuario);
 
    foreach ($resultado as $f) {
        if ($f['ID_USUARIO'] == $id_usuario) {
            echo '
                <body>
                    <div class="container mt-5">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white text-center">
                                <h4>Registrar Usuario</h4>
                            </div>
                            <div class="card-body">
                                <form action="../../Controlador/Usuarios/Modificar_Usuarios.php" method="POST">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Identificacion</label>
                                            <input type="number" name="identificacion_usuario" class="form-control" required value="'.$f['ID_USUARIO'].'">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Nombres</label>
                                            <input type="text" name="nombres_usuario" class="form-control" required value="'.$f['NOMBRES_USUARIO'].'">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Apellidos</label>
                                            <input type="text" name="apellidos_usuario" class="form-control" required value="'.$f['APELLIDOS_USUARIO'].'">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Telefono</label>
                                            <input type="number" name="telefono_usuario" class="form-control" required value="'.$f['TELEFONO_USUARIO'].'">
                                        </div>
                                    </div>
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Fecha de nacimiento</label>
                                            <input type="date" name="fecha_na_usuario" class="form-control" required value="'.$f['FECHA_NA_USUARIO'].'">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Correo Electronico</label>
                                            <input type="email" name="correo_usuario" class="form-control" required value="'.$f['CORREO_USUARIO'].'">
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                    <a href="Listar_Usuarios.php" class="btn btn-danger">Volver</a>
                                </form>
                            </div>
                        </div>
                    </div>
                </body>
            ';
        }
 
    }
}
?>