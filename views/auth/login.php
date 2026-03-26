<main class="contenedor seccion contenido-centrado">
		<h1>Iniciar Session</h1>
       
		<?php
			foreach($errores as $error ) : ?>
			<div class="alerta error">
				<?php echo $error; ?>
			</div>
		<?php endforeach; ?>

	<form method ="POST" class="formulario" action="/login">
		 <fieldset>
				<legend>Email y Password </legend>

				<label for="email">Email</label>
				<input type="email" name = "email" placeholder="Tu email" id="email" require>

				<label for="password">Clave</label>
				<input type="password" name = "password" id="password" require>

			</fieldset>
			<input type="submit" value="Iniciar Session" class = "boto boton-verde">
	</fomr>

	</main>