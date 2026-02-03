<?php
    require '../../includes/templates/app.php';
    //     ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    use App\Vendedor;

    //en un metodo para no tener que usar $_session['login']
    estadoAutenticado();

    $vendedor= new Vendedor;

    $errores = Vendedor::getErrores();

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        //crear una nueva instacia 
        $vendedor= new Vendedor($_POST['vendedor']);
       
       //validar que no este vacio
       $errores= $vendedor-> validar();

         if (empty($errores)) {
           $vendedor->guardar();
        }
    }
    $otroLugar= true;
    include '../../includes/templates/header.php';
?>

    <main class="contenedor seccion">
        <h1>Registrar vendedor</h1>

        <a href="../index.php" class="boton boton-verde ">volver</a>

        <?php foreach($errores as $eror) :    ?>
            <div class="alerta  error">
                <?php echo $eror; ?>
            </div>
            
        <?php endforeach;   ?>    

        <form class="formulario" method="POST" action="/proyecto-portafolio-udemy-5/admin/vendedor/crear.php" >
          <?php
          include '../../includes/templates/formulario_vendedores.php';
          ?>

            <input type="submit" value="Registrar vendedor(a)" class="boton boton-verde">
        </form>
    </main>

    <?php
     include '../../includes/templates/footer.php';
    ?>

    
</body>
</html>   
    