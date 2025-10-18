<?php

    require_once "../BackEnd/Conexion.php";
    
    $sql = "SELECT Id,Nombres,Apellidos,
            CASE WHEN GENERO = 'F' THEN 'Femenino' ELSE 'Masculino'END Genero,
            Direccion,Fecha_Nacimiento,Fecha_Ingreso,Salario FROM EMPLEADOS ";
   $query = $conexion->prepare($sql);
   $query->execute();         
  
    //codigo para insertar los valores en la base de datos 
    if(!empty($_POST["btnguardar"]))
    {
        if(!empty($_POST["nombres"]) and !empty($_POST["apellidos"]) and !empty($_POST["genero"])
        and !empty($_POST["direccion"]) and !empty($_POST["fechanac"]) and !empty($_POST["fechaing"])
        and !empty($_POST["salario"])) 
    {

    $nombres=htmlspecialchars($_POST["nombres"]);
    $apellidos=htmlspecialchars($_POST["apellidos"]);
    $genero=htmlspecialchars($_POST["genero"]);
    $direccion=htmlspecialchars($_POST["direccion"]);
    $fecha_nac=htmlspecialchars($_POST["fechanac"]);
    $fecha_ing=htmlspecialchars($_POST["fechaing"]);
    $salario=htmlspecialchars($_POST["salario"]);

    $sql = ("INSERT INTO EMPLEADOS(nombres,apellidos,genero,direccion,
            fecha_nacimiento,fecha_ingreso,salario)
            VALUES(:nombres,:apellidos,:genero,:direccion,:fecha_nac,:fecha_ing,:salario) ");
    $resultado = $conexion->prepare($sql);

    $resultado->execute([
        ':nombres' => $nombres,
        ':apellidos' => $apellidos,
        ':genero' => $genero,
        ':direccion' => $direccion,
        ':fecha_nac' => $fecha_nac,
        ':fecha_ing' => $fecha_ing,
        ':salario' => $salario

    ]);

    if($resultado){
        echo '<div class="alert alert-success">Empleado registrado correctamente</div>';
        header("Location:Empleados.php?success=1");
        exit();
    }
    else
    {
      echo '<div class="alert alert-danger">no se pudo registrar el empleado</div>';  
    }
   }
   else
   {
    echo '<div class="alert alert-danger">uno o mas campos estan vacios</div>'; 
   }
}



?>