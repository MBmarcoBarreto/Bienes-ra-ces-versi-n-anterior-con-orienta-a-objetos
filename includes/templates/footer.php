<footer class="footer seccion">
        <div class="contenedor contenedor-footer">
            <nav class="navegacion">
                <a href="nosotro.php">Nosotros</a>
                <a href="anuncios.php">Anuncios</a>
                <a href="blog.php">Blog</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </div>

        <p class="copyright">Todos los derechos reservados  <?php echo date('d-m-y')  ?> &COPY;</p>
        
    </footer>

    <script src=<?php echo $otroLugar ?"../../build/js/bundle.min.js" : ($otroOtroLugar  ? "../build/js/bundle.min.js" :"build/js/bundle.min.js");?>  ></script>