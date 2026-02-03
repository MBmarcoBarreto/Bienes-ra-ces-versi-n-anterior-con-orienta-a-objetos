<?php

use App\propiedad;
use App\Vendedor;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

    require '../../includes/templates/app.php';
    //en un metodo para no tener que usar $_session['login']
    estadoAutenticado();
    
    $id= $_GET['id'];
    $id= filter_var($id, FILTER_VALIDATE_INT);

    //validar que sea un id valido 
    if(!$id){
        header('Location: /proyecto-portafolio-udemy-5/admin/index.php');
    }
 
   //obtener los datos de la propiedad
   $propiedad = propiedad::find($id);

    //consultar para obtener los vendedores
    $vendedor = Vendedor::all();

  //arreglo co mensaje de errores  
    $error = propiedad::getErrores();

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
 
        //asigna los atributos
        $args = $_POST['propiedad'];

        $propiedad->sincronizar($args);
        
      //validacion  
       $error = $propiedad -> validar();

      //generar un nombre 
        $nombreImagen = md5( uniqid( rand(),true)) .'.jpg'; 

      //subida de archivo
      if ($_FILES['propiedad']['tmp_name']['imagen']) {
          $manager = new ImageManager(new Driver());
          $image = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
          $propiedad->setImagen($nombreImagen);
        }

        //verificar que el array este vacio para insrtar.
        if(empty($error)){
            if ($_FILES['propiedad']['tmp_name']['imagen']){
                $image->save(CARPETA_IMAGENES . $nombreImagen);
            }
             
            //subida de archivos
            $propiedad-> guardar();
        }
    }

    $otroLugar= true;
    include '../../includes/templates/header.php';
?>
    <main class="contenedor seccion">
        <h1>Actualizar</h1>

        <a href="../index.php" class="boton boton-verde ">volver</a>

        <?php foreach($error as $eror) :    ?>
            <div class="alerta  error">
                <?php echo $eror; ?>
            </div>
        <?php endforeach;   ?>    

        <form class="formulario" method="POST"  enctype="multipart/form-data" >
            
            <?php include '../../includes/templates/formulario_propiedades.php'; ?>

            <input type="submit" value="actualizar propiedad" class="boton boton-verde">
        </form>
    </main>
    <?php
     include '../../includes/templates/footer.php';
    ?>
</body>
</html>