<main class="contenedor seccion">
		<h1>Añadir Vededor/a</h1>
		<a href="/admin" class="boton boton-verde">Volver</a>

		<?php foreach($errores as $error): ?>
		<div class = "alerta error">
			<?php echo $error; ?>
			
		</div>

		<?php endforeach; ?>

		<form class="formulario" method="POST" acction="vendedores/crear.php">

			<?php include 'formulario.php'; ?>
			<input type="submit" class="boton boton-verde" value="Registrar Vendedor"> 	
		</form>
		  
		
		<a href="/admin" class="boton boton-verde">Volver</a>
</main>