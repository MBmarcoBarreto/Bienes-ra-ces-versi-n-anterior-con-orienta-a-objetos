<?php

//importar la conexcion
include 'includes/templates/app.php';
 $bd = conectarBD();

//crear un email y password
$email= "correo@correo.com";
$password= "123456";
$passwordhash= password_hash($password, PASSWORD_DEFAULT);

//var_dump($passorwordhash);

//query para crear el usuario
$query = "INSERT INTO usuarios(email,password) VALUES ('${email}','${passwordhash}')";

echo $query;
//exit;

//agregarlo a la base de datos
mysqli_query($bd,$query);