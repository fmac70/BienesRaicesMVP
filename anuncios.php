<?php
	require 'includes/app.php';
	//$inicio =	true;
	incluirTemplate('header');
?>

	<main class="seccion contenedor">
		<h2>Casas y Depas en Venta</h2>
			<div class = "contenedor-anuncios">
				<?php
					$limite	=6;
					include 'includes/templates/anuncios.php';
				?>
			</div>
	</main>

	<?php incluirTemplate('footer');?>

  <script src="build/js/bundle.min.js"></script>
</body>
</html>