<?php
 $inicio = true;
 require 'includes/templates/app.php';
 include './includes/templates/header.php';
 
?>
<!-- cierre de la barra -->

    <main class="contenedor seccion">
        <h1>Mas sobre Nosotros</h1>
        <div class="iconos-nosotros">
            <div class=" icono">
                <img src="build/img/icono1.svg" alt="icono de seguridad" loading="lazy">
                <h3>Seguridad</h3>
                <p> dolore quasi ipsa quae fugit rerum debitis dolorum adipisci, nam placeat quibusdam expedita neque ex consectetur, assumenda vero facilis.</p>
            </div>
                <div class="icono">
                    <img src="build/img/icono2.svg" alt="icono de precio" loading="lazy">
                <h3>Precio</h3>
                <p> dolore quasi ipsa quae fugit rerum debitis dolorum adipisci, nam placeat quibusdam expedita neque ex consectetur, assumenda vero facilis.</p>
                </div>
                <div class="icono">
                    <img src="build/img/icono3.svg" alt="icono de tiempo" loading="lazy">
                    <h3>Tiempo</h3>
                    <p> dolore quasi ipsa quae fugit rerum debitis dolorum adipisci, nam placeat quibusdam expedita neque ex consectetur, assumenda vero facilis.</p> 
                </div>
        </div>
    </main>

    <section class="contenedor seccion">
        <h2>Casas y Departamentos en ventas</h2>
        <?php
            include 'includes/templates/anuncios.php';
         ?>
                  
        <div class="alinear-derecha">
            <a href="anuncios.php" class="boton-verde">Ver Todas</a>
        </div>
      
    </section>

    <section class="imagen-contacto">
        <h2>Encuentra la casa de tus sueños</h2>
        <p>Llena el formulario de contacto y un asesor se pondra en ontacto contigo</p>
        <a href="contacto.html" class="boton-amarillo-default">Contactanos</a>
    </section>

    <div class="contenedor seccion  seccion-inferior">
        <section class="blog">
            <h3>Nuestro blog</h3>
            <article class="entrada-blog">
                <div class="imagen">
                    <picture>
                        <source srcset="build/img/blog1.webp" type="image/webp">
                            <source srcset="build/img/blog1.jpg" type="image/jpeg">
                            <img src="build/img/blog1.webp" alt="texto entrada blog" loading="lazy">
                       </picture>
                </div>

                <div class="texto-entrada">
                    <a href="entrada.html">
                        <h4>Terraza en el techo de tu casa</h4>
                        <p class="informacion-meta">Escrito el: <span>20/10/2024</span> por: <span>Admin</span></p>
                        <p>
                            Consejos para construir una terraza en el techo de tu casa con los mejores materiales y ahorrando dinero
                        </p>
                    </a>
                </div>
            </article>

            <article class="entrada-blog">
                <div class="imagen">
                    <picture>
                        <source srcset="build/img/blog2.webp" type="image/webp">
                            <source srcset="build/img/blog2.jpg" type="image/jpeg">
                            <img src="build/img/blog1.webp" alt="texto entrada blog" loading="lazy">
                       </picture>
                </div>

                <div class="texto-entrada">
                    <a href="entrada.html">
                        <h4>Guia para la decoracion de tu hogar</h4>
                        <p class="informacion-meta">Escrito el: <span>20/10/2024</span> por: <span>Admin</span></p>
                        <p>
                           Maximiza el espacio en tu hogar en este guia,aprende a combinar muebles y colores para darle vida a tu espacio
                        </p>
                    </a>
                </div>
            </article>
        </section>

        <section class="testimoniales">
            <h3>Testimoniales</h3>
            <div class="testimonial">
                <blockquote>
                    El personal se compoto de una excelente forma,muy buena atencion y la casa que me ofrecieron cumple con todas mis expectativas.
                </blockquote>
                <p>Marco Barreto</p>
            </div>
        </section>
    </div>
    <?php
     include './includes/templates/footer.php';
    ?>

   
</body>
</html>