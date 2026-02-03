<?php
 if(!isset($_SESSION)){
    session_start();
 }

 $auth= $_SESSION['login'] ?? false;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" <?php  if($otroLugar){ ?>
                          href="../../build/css/app.css" 
                          <?php }else if($otroOtroLugar){  ?> 
                            href="../build/css/app.css"
                            <?php }else{  ?>
                            href="build/css/app.css"
                            <?php  }  ?> >
    <title>Bienes Raices</title>
</head>
<body>
    <header class="header <?php  echo $inicio ? "inicio": ''; ?> ">
        <div class="contenedor contenido-header">
            <div class="barra">
                <a href="/proyecto-portafolio-udemy-5/index.php">
                    <img src= <?php echo $otroLugar ?"../../build/img/logo.svg" : ($otroOtroLugar  ? "../build/img/logo.svg" : "build/img/logo.svg"); ?>  alt="logotipo de Bienes Raices">
                </a>
                    

                <div class="mobile-menu">
                    <img  src= <?php echo $otroLugar?"../../build/img/barras.svg"  :($otroOtroLugar  ? "../build/img/barras.svg" : "build/img/barras.svg");?>   alt="icono de menu responsive">
                </div>

                <div class="derecha">
                    <img class="dark-mode-boton" src= <?php echo $otroLugar?"../../build/img/dark-mode.svg"  :($otroOtroLugar  ? "../build/img/dark-mode.svg" :"build/img/dark-mode.svg");?>  >
                    <nav class="navegacion">
                        <a href="nosotros.php">Nosotros</a>
                        <a href="anuncios.php">Anuncios</a>
                        <a href="blog.php">Blog</a>
                        <a href="contacto.php">Contacto</a>
                        <?php if($auth):  ?>
                            <a href="cerrar_sesion.php">Cerrar Sesion</a>
                        <?php endif;  ?>    
                    </nav>
                </div>
                
            </div>

            <?php if($inicio){  ?>
            <h1>Venta de Casas y Departamentos Exclusivos de Lujo</h1>
            <?php  } ?>
        </div>
       
    </header>