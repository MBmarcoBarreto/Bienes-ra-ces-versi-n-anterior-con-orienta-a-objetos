<?php
require '../../includes/templates/app.php';
use App\Vendedor;

estadoAutenticado();

// 1. Tomar el ID ya sea por GET (primera carga) o por POST (cuando se envía el form)
$id = $_GET['id'] ?? $_POST['vendedor']['id'] ?? null;
$id = filter_var($id, FILTER_VALIDATE_INT);

if (!$id) {
    header('Location: /proyecto-portafolio-udemy-5/admin/index.php');
    exit;
}

// 2. Obtener el vendedor
$vendedor = Vendedor::find($id);
$errores = Vendedor::getErrores();

// 3. Si se envía el formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // actualizar atributos
    $args = $_POST['vendedor'];
    $vendedor->sincronizar($args);

    
    $errores = $vendedor->validar();

    // si no tiene errores guardar
    if (empty($errores)) {
        $vendedor->guardar();
    }
}

$otroLugar = true;
include '../../includes/templates/header.php';
?>

<main class="contenedor seccion">
    <h1>Actualizar vendedor(a)</h1>
    <a href="../index.php" class="boton boton-verde">Volver</a>

    <?php foreach ($errores as $error): ?>
        <div class="alerta error"><?php echo s($error); ?></div>
    <?php endforeach; ?>

    <form class="formulario" method="POST" action="">
        <?php include '../../includes/templates/formulario_vendedores.php'; ?>
        <input type="submit" value="Guardar cambios" class="boton boton-verde">
    </form>
</main>

<?php include '../../includes/templates/footer.php'; ?>

