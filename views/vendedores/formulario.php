<fieldset>
	<legend>Informacion Generral</legend>

		<label for="nombre">Nombre:</label>
		<input type="text" id="nombre" name="vendedor[nombre]" value = "<?php echo s( $vendedor->nombre); ?>" placeholder="nombre del vendedor">

        <label for="apellido">Apellido:</label>
		<input type="text" id="apellido" name="vendedor[apellido]" value = "<?php echo s( $vendedor->apellido); ?>" placeholder="apellido del vendedor">

        <label for="telefono">Telefono:</label>
		<input type="tel" id="telefono" name="vendedor[telefono]" value = "<?php echo s( $vendedor->telefono); ?>" placeholder="telefono del vendedor">
</fieldset>