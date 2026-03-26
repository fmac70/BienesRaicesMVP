<fieldset>
	<legend>Informacion Generral</legend>

		<label for="titulo">Titulo:</label>
		<input type="text" id="titulo" name="propiedad[titulo]" value = "<?php echo s( $propiedad->titulo); ?>" placeholder="titulo propiedad">

        <label for="precio">Precio:</label>
		<input type="number" id="precio" name="propiedad[precio]" value = "<?php echo s( $propiedad->precio ); ?>" placeholder="precio propiedad">

		<label for="imagen">Imagen:</label>
		<input type="file" id="imagen" name="propiedad[imagen]" accept="image/jpeg">
		<?php if ($propiedad->imagen) { ?>
			<img src="/imagen/<?php echo $propiedad->imagen ?>" class="image-small">
		<?php } ?>
				
		<label for="descripcion">Descripcion:</label>
		<textarea id="descripcion" name="propiedad[descripcion]" value =  ""><?php echo s( $propiedad->descripcion ); ?></textarea>

</fieldset>

<fieldset>
	<legend>Informacion de la Propiedad</legend>
		<label for="habitaciones">Habitaciones:</label>
		<input type="number" id="habitaciones" name="propiedad[habitaciones]"  value = "<?php echo $propiedad->habitaciones; ?>" placeholder="Eje: 2" min="1" max="9">
			
		<label for="wc">Baños:</label>
		<input type="number" id="wc" name="propiedad[wc]" value = "<?php echo $propiedad->wc; ?>" placeholder="Eje: 2" min="1" max="9">
		
		<label for="estacionamiento">Estacionamiento:</label>
		<input type="number" id="estacionamiento" name="propiedad[estacionamiento]" value = "<?php echo $propiedad->estacionamiento; ?>" placeholder="Eje: 2" min="1" max="9">
</fieldset>

 <fieldset>
<legend>Vendedor</legend>
	<label for="vendedor">Vendedor</label>
	<select name="propiedad[vendedor_id]" id="vendedor">
	    <option selected value="">-- Seleccione --</option>
	    <?php foreach($vendedores as $vendedor) { ?>
	    	<option
				<?php echo	$propiedad->vendedor_id === $vendedor->id ? 'selected' : '' ?> 
				value="<?php echo $vendedor->id ?>"><?php echo s($vendedor->nombre) . " " . s($vendedor->apellido); ?> </option> 
	    <?php } ?>
    </select>
	 </fieldset>