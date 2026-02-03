<?php
    require '../../includes/templates/app.php';

    use App\propiedad;
    use App\Vendedor;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

    //en un metodo para no tener que usar $_session['login']
    estadoAutenticado();

    //consultar todos los vendedores
    $vendedor = Vendedor::all();

    $propiedad= new propiedad;

    $errores = propiedad::getErrores();

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //    echo "<pre>";
        //  var_dump($_POST);
        // echo "</pre>";

        //     echo "<pre>";
        //    var_dump($_FILES);
        //     echo "</pre>";

        $propiedad= new propiedad($_POST['propiedad']);

       //generar un nombre 
        $nombreImagen = md5( uniqid( rand(),true)) .'.jpg';

        if ($_FILES['propiedad']['tmp_name']['imagen']) {
          $manager = new ImageManager(new Driver());
          $image = $manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800,600);
          $propiedad->setImagen($nombreImagen);
        }

        $errores = $propiedad -> validar();

      //debugear($propiedad);

      //forma de sanitifzar las entrada de datos de forma en prgramacion secuencial
    //     $titulo =mysqli_real_escape_string($bd, $_POST['titulo']);
    //     $precio =mysqli_real_escape_string($bd, $_POST['precio']);
    //     $descripcion=mysqli_real_escape_string($bd, $_POST['descripcion']);
    //     $habitacion =mysqli_real_escape_string($bd, $_POST['habitacion']);
    //     $wc =mysqli_real_escape_string($bd, $_POST['wc']);
    //     $estacionamiento =mysqli_real_escape_string($bd, $_POST['estacionamiento']);
    //     $vendedorId =mysqli_real_escape_string($bd, $_POST['vendedor']);
    //     $creado = date('y/m/d');
    //   // asignar files hacia una variable 

        
        //verificar que el array este vacio para insrtar.
        if(empty($errores)){

            if(!is_dir(CARPETA_IMAGENES)){
                mkdir(CARPETA_IMAGENES);
            }

            //guarda la imagen en el servidor
           
            $image->save(CARPETA_IMAGENES . $nombreImagen);

            $propiedad->guardar();
        } 
    }

    $otroLugar= true;
    include '../../includes/templates/header.php';
?>

    <main class="contenedor seccion">
        <h1>crear</h1>

        <a href="../index.php" class="boton boton-verde ">volver</a>

        <?php foreach($errores as $eror) :    ?>
            <div class="alerta  error">
                <?php echo $eror; ?>
            </div>
            
        <?php endforeach;   ?>    

        <form class="formulario" method="POST" action="/proyecto-portafolio-udemy-5/admin/propiedades/crear.php" enctype="multipart/form-data" >
          <?php
          include '../../includes/templates/formulario_propiedades.php';
          ?>

            <input type="submit" value="crear propiedad" class="boton boton-verde">
        </form>
    </main>

    <?php
     include '../../includes/templates/footer.php';
    ?>

    
</body>
</html>