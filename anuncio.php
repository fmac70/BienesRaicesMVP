<?php
	//require 'includes/funciones.php';
	require 'includes/app.php';
	$inicio =	true;
	incluirTemplate('header');
?>

    <main class="contenedor seccion contenido-centrado">
       

        <?php
		    include 'includes/templates/anuncio.php';
		?>
    </main>

	<?php incluirTemplate('footer');?>

    <script src="build/js/bundle.min.js"></script>
</body>
</html>