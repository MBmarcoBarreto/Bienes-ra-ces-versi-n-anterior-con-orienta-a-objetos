 <fieldset>
                <legend>Informacion General</legend>
                <label for="titulo">Titulo</label>
                <input type="text" id="titulo" name="propiedad[titulo]" placeholder="Titulo Propiedad " value="<?php echo s($propiedad->titulo); ?>">

                <label for="precio">Precio</label>
                <input type="number" id="precio" name="propiedad[precio]" placeholder="Precio de propiedad " value="<?php echo s($propiedad->precio); ?>">

                <label for="imagen">Imagen</label>
                <input type="file"  id="imagen"  accept="imagen/jpeg , imagen/png" name="propiedad[imagen]">

                <?php if ($propiedad->imagen) { ?>
                    <img src="/proyecto-portafolio-udemy-5/includes/imagenes/<?php echo $propiedad->imagen; ?>" class="imagen-small">
                <?php  } ?>    

                <label for="descripcion">Descripcion</label>
                <textarea name="propiedad[descripcion]" id="descripcion" cols="30" rows="10"> <?php echo s($propiedad->descripcion);?></textarea>
            </fieldset>

            <fieldset>
                <legend>Informacion Propiedad</legend>

                <label for="habitaciones">Habitaciones</label>
                <input type="number" id="habitaciones" name="propiedad[habitaciones]" placeholder="Ej:3" min="1" max="9" value="<?php echo s($propiedad->habitaciones); ?>">

                <label for="wc">Baños</label>
                <input type="number" id="wc" name="propiedad[wc]" placeholder="Ej:3" min="1" max="9" value="<?php echo s( $propiedad->wc); ?>">

                <label for="estacionamientos">Estacionamientos</label>
                <input type="number" id="estacionamiento" name="propiedad[estacionamiento]"  placeholder="Ej:3" min="1" max="9" value="<?php echo s($propiedad->estacionamiento); ?>">
            </fieldset>

            <fieldset>
                <legend>Vendedor</legend>

                <label for="vendedor">vendedor</label>
                 <select name="propiedad[vendedor_id]" id="vendedor">
                    <option selected value="">--Seleccione--</option>
                    <?php foreach($vendedor as $vendedores ): ?>
                        <option <?php echo $propiedad->vendedor_id === $vendedores->id ? 'selected' : ''; ?>  
                          value="<?php echo s($vendedores->id); ?>">
                        <?php echo s($vendedores->nombre). " ". s($vendedores->apellido); ?> </option>
                        <?php endforeach;?>
                </select> 
            </fieldset>