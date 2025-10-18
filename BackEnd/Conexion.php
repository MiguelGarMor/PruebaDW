<?php
  
  $servidor = "localhost";
  $usuario = "root";
  $clave = "";
  $basedatos = "desarrollo";
  $charset = "utf-8";
  $dns = "mysql:host=$servidor;dbname=$basedatos;$charset";
  $conexion = new PDO($dns,$usuario,$clave);

?>