<?php


function conectarBD() : mysqli{

    $bd = new mysqli('localhost','root','1234','bienes_raices_crud');

   if(!$bd){
     echo 'error no se pudo conectar :c';
     exit;
   }

   return $bd;
}