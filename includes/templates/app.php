<?php
 require 'funciones.php';
 require __DIR__ . '/../config/database.php';
 require __DIR__. '/../../vendor/autoload.php';
 
 $bd= conectarBD();
  use App\ActionRecord;

//conectarse a la base de datos
ActionRecord::setDB($bd);
