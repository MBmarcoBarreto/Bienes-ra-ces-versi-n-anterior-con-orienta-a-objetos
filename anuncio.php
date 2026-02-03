<?php
    //inportar la base de datos
    //ya no se necesita la importacion de bd ya que en app.php ya lo tiene no(databases.php) si(app.php)
 require 'includes/templates/app.php';
 use App\propiedad;

    $id=$_GET['id'];
    $id= filter_var($id, FILTER_VALIDATE_INT);

    if(!$id){
    header('Location: /proyecto-portafolio-udemy-5/index.php');
    }
    $propiedad = propiedad::find($id);


 include './includes/templates/header.php';
?>
<style>
    .descriN{
        max-width: 75rem;
        word-wrap: break-word;
    }
</style>
    <main class="contenedor seccion contenido-centrado">
        <h1><?php  echo $propiedad->titulo; ?></h1>
        
            <img loading="lazy" src="imagenes/<?php  echo $propiedad->imagen; ?>" alt="imagen de la propiedad">
        

        <div class="resumen-propiedad">
            <p class="precio">$<?php  echo $propiedad->precio; ?></p>
            <ul class="iconos-caractericas">
                <li>
                    <img  class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
                    <p><?php  echo $propiedad->wc; ?></p>
                </li>
                <li>
                    <img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
                    <p><?php  echo $propiedad->estacionamiento; ?></p>
                </li>
                <li>
                    <img class="icono"  loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono habitaciones">
                    <p><?php  echo $propiedad->habitaciones; ?></p>
                </li>
            </ul>

            <p class="descriN"><?php  echo $propiedad->descripcion; ?></p>

            <p>Aliquam lectus magna, luctus vel gravida nec, iaculis ut augue. Praesent ac enim lorem. Quisque ac dignissim sem, non condimentum orci. Morbi a iaculis neque, ac euismod felis. Fusce augue quam, fermentum sed turpis nec, hendrerit dapibus ante. Cras mattis laoreet nibh, quis tincidunt odio fermentum vel. Nulla facilisi.</p>
        </div>
    </main>
    <?php
     include './includes/templates/footer.php';
    ?>

    <script src="build/js/bundle.min.js"></script>
    
</body>
</html>