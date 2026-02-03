<?php
 //conectar con la bd
 require 'includes/templates/app.php';
 $bd = conectarBD();

 $errores =[];
//autenticar el usuario
if($_SERVER['REQUEST_METHOD']=== 'POST'){
    //var_dump($errores);

    $email=mysqli_real_escape_string($bd,filter_var( $_POST['email'], FILTER_VALIDATE_EMAIL));
    $password= mysqli_real_escape_string($bd, $_POST['password']);

    //  echo "<pre>";
    //   var_dump($email);
    //  echo "</pre>";
   
    if(!$email){
        $errores[] = "El E-mail es obligatorio o no es valido";
    }
    if(!$password){
        $errores[] = "El passoword es obligatorio";
    }



    if(empty($errores)){
       
        //conprobar si el usuario existe
        $query = "SELECT * FROM usuarios WHERE email = '${email}'";
        $resultado= mysqli_query($bd,$query);
        //var_dump($resultado);

        if ($resultado -> num_rows) {
            # revisar si el password es correcto
            $usuario= mysqli_fetch_assoc($resultado);

            //verificar si el password es correcto o no
            $auth = password_verify($password, $usuario['password']);

            if ($auth) {
                //el usuario esta autenticado
                session_start();

                var_dump($_SESSION);
                $_SESSION['email']= $usuario['email'];
                $_SESSION['login'] = true;

                header('Location: /proyecto-portafolio-udemy-5/admin/index.php');

            } else {
                $errores[] = 'El password es incorrecto';
            }
            
        } else {
            # code...
            $errores[]= "usuario no existe";
        }
        
    }
    
}
// incluye el header
include 'includes/templates/header.php';
?>

    <main class="contenedor seccion contenido-centrado">
        <h1>inicio sesion</h1>
        <?php  foreach($errores as $error): ?>
            <div class="alerta error">
            <?php echo $error; ?> 
            </div>

            <?php endforeach; ?> 
        <form class="formulario" method="POST">
        <fieldset>
                <legend>Email y password</legend>

                <label for="email">E-mail</label>
                <input type="email" name="email" placeholder="Tu Email" id="email" require>

                <label for="password">password</label>
                <input type="password" name="password" placeholder="Tu password" id="password" require>

                
            </fieldset>
            <input type="submit" value="iniciar sesion" class="boton boton-verde">
        </form>
    </main>

    <?php
     include 'includes/templates/footer.php';
    ?>

    <script src="build/js/bundle.min.js"></script>
</body>
</html>