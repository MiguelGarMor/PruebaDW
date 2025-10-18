<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplicacion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="container-fluid row">
        <form class="col-5 p-3" method="POST">
            <div class="card mb-3">
                <?php 
                   require_once "../BackEnd/Conexion.php";
                   require_once "../BackEnd/Operaciones.php";
                ?>

                <div class="card card-header">
                    <h4 class="card-title">Registro de Empleados</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="form-group">
                            <label for="">Nombres</label>
                            <input type="text" class="form-control" name="nombres" autocomplete="off">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Apellidos</label>
                            <input type="text" class="form-control" name="apellidos" autocomplete="off">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Genero</label>
                            <select name="genero" class="form-select">
                                <option value="F">Femenino</option>
                                <option value="M">Masculino</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Direccion</label>
                            <input type="text" class="form-control" name="direccion" autocomplete="off">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Fecha Nacimiento</label>
                            <input type="date" class="form-control" name="fechanac" autocomplete="off">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Fecha Ingreso</label>
                            <input type="date" class="form-control" name="fechaing" autocomplete="off">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="">Salario</label>
                            <input type="money_format" class="form-control" name="salario" autocomplete="off">
                        </div>
                    </div>
                    <br>
                </div>
                <div class="card-footer">
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" name="btnguardar" value="ok">Guardar</button>
                        <button class="btn btn-danger" name="btnsalir">Salir</button>
                    </div>
                </div>
            </div>
        </form>
        <div class="col-7 p-4" id="listado">
            <div class="card card-info">
                <div class="card-header">
                    <h4 class="card-title">Listado de Empleados</h4>
                </div>
                <div class="card-body">
                    <table class="table table-responsive table-bordered table-hover table-striped">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Apellido</th>
                                <th scope="col">Genero</th>
                                <th scope="col">Direccion</th>
                                <th scope="col">F.Nacimiento</th>
                                <th scope="col">F.Ingreso</th>
                                <th scope="col">Salario</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($query as $empleado): ?>
                                <tr>
                                    <th><?=htmlspecialchars($empleado['Id']) ?></th>
                                    <td><?=htmlspecialchars($empleado['Nombres']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Apellidos']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Genero']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Direccion']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Fecha_Nacimiento']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Fecha_Ingreso']) ?></td>
                                    <td><?=htmlspecialchars($empleado['Salario']) ?></td>
                                    <td>
                                        <a href="" class="btn btn-small btn-warning" name="editar"><i class="bi bi-pencil"></i></a>
                                        <a href="" class="btn btn-small btn-danger"><i class="bi bi-trash3"></i></a>
                                    </td> 
                                </tr>
                            <?php endforeach; ?>    
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>