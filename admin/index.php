<?php
    
    require '../includes/templates/app.php';

    //importa las clases
    use App\propiedad;
     use App\Vendedor;
    //extrae del login si esta autenticado para entrar al index
     estadoAutenticado();
    
    //implementar un metodo para obtener todas las propiedades
     $propiedades = propiedad::all();
     $vendedor = Vendedor::all();
    
    //muestra un mensaje condicional
    $mensaje = $_GET['resultado'] ?? null;

    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $id = $_POST['id'];
        $id = filter_var($id, FILTER_VALIDATE_INT);

        if($id){
            $tipo = $_POST['tipo'];

            if (validaTipoDeContenido($tipo)) {

                if ($tipo === 'propiedad') {
                    //eliminar archivo
                    $propiedad = propiedad::find($id);

                    $propiedad->eliminar();
                } else if($tipo === 'vendedor'){
                    $vendedor = Vendedor::find($id);

                    $vendedor->eliminar();
                }
            }
        }
    }
    //incluye un template
    $otroOtroLugar= true;
 include '../includes/templates/header.php';
?>

    <main class="contenedor seccion">
        <h1>Administrador de bienes raices</h1>

          <?php  
           $resultado = mostrarNotificacion(intval($mensaje));
             if($resultado):?>
             <p class="alerta exito"><?php echo s($resultado);  ?></p>
            <?php endif;  ?>

        <a href="propiedades/crear.php" class="boton boton-verde">Nueva propiedad</a>
        <a href="vendedor/crear.php" class="boton boton-verde">Nuevo(a) vendedor</a>

        <h2>Propiedades</h2>
            <table class="propiedades">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titulo</th>
                        <th>Imagen</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                    <!-- Mostrar los resultados -->
                <tbody>
                <?php foreach($propiedades as $propiedad) :  ?>
                    <tr>
                        <td><?php  echo $propiedad->id; ?></td>
                        <td><?php  echo $propiedad->titulo; ?></td>
                        <td> <img src="../includes/imagenes/<?php echo $propiedad->imagen; ?>"  class="imagen-tabla"></td>
                        <td>$<?php  echo $propiedad->precio; ?></td>
                        <td>
                            <form method="POST" class="w-100">
                                <input type="hidden" name="id" value="<?php echo $propiedad->id; ?>">
                                <input type="hidden" name="tipo" value="propiedad">
                                 <input type="submit" class="boton-rojo-block" value="eliminar">
                            </form>
                            
                            <a href="propiedades/actualizar.php?id=<?php  echo $propiedad->id; ?>" class="boton-amarillo">Actualizar</a>
                        </td>
                    </tr>
                    <?php  endforeach; ?>
                </tbody>
            </table>
            <h2>Vendedores</h2>

            <table class="propiedades">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre y Apellido</th>
                        <th>Telefono</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                    <!-- Mostrar los resultados -->
                <tbody>
                <?php foreach($vendedor as $vendedores) :  ?>
                    <tr>
                        <td><?php  echo $vendedores->id; ?></td>
                        <td><?php  echo $vendedores->nombre ." " . $vendedores->apellido ; ?></td>
                        <td><?php  echo $vendedores->telefono; ?></td>
                        <td>
                            <form method="POST" class="w-100">
                                <input type="hidden" name="id" value="<?php echo $vendedores->id; ?>">
                                 <input type="hidden" name="tipo" value="vendedor">
                                <input type="submit" class="boton-rojo-block" value="eliminar">
                            </form>
                            <a href="vendedor/actualizar.php?id=<?php  echo $vendedores->id; ?>" class="boton-amarillo">Actualizar</a>
                        </td>
                    </tr>
                    <?php  endforeach; ?>
                </tbody>
            </table>
    </main>

    <?php
     include '../includes/templates/footer.php';
    ?>

    
</body>
</html>