<?php

//consa incompleta para reducir el tamaño de escritura del include
define('TEMPLATES_URL'  ,__DIR__.  '/templeates');
define('FUNCIONES_URL',__DIR__. 'funciones.php');
define('CARPETA_IMAGENES', __DIR__ .'/../imagenes/');
 function ingluirTemplates(String $nombre){
    include "./includes/templates/${nombre}.php";
}

//este si funciona para saber si esta logeado
function estadoAutenticado()  {
    session_start();

    if(!$_SESSION['login']){
        header('Location: /proyecto-portafolio-udemy-5/index.php');
    }

   
}

function debugear($variable){
    
      echo "<pre>";
     var_dump($variable);
      echo "</pre>";
      exit;
}

//escapa el html /sanitizar 
function s($html): string{
  $s = htmlspecialchars($html);
  return $s;
}

//valida que el tipo sea deacuerdo a lo que esta en el array y no funcione si es otro
function validaTipoDeContenido($tipo){
    $tipos = ['propiedad','vendedor'];

    return in_array($tipo, $tipos);
}

//mostrar los mensajes
function mostrarNotificacion($codigo){
        $mensaje = '';

            switch ($codigo) {
                case 1:
                    $mensaje = 'Creado correctamente';
                    break;
                case 2:
                    $mensaje = 'Actualizado correctamente';
                    break;
                case 3:
                    $mensaje = 'Borrado correctamente';
                    break;    
                default:
                    $mensaje = false;
                    break;
            }
        return $mensaje;    
    }