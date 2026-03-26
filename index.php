<?php
	require 'includes/app.php';
	$inicio =	true;
	incluirTemplate('header', $inicio);
?>

	<main class="contenedor seccion">

		<h1>Mas Sobre Nosotros</h1>
		<div class = "iconos-nosotros">
			<div class="icono">
				<img src="build/img/icono1.svg" alt="seguridad" loading="lazy">
				<h3>Seguridad</h3>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto doloribus numquam, eum quas quaerat laudantium culpa est reiciendis nobis deserunt neque, temporibus cum! Facere quibusdam, tempore voluptates veniam illo deleniti?</p>
			</div>

			<div class="icono">
				<img src="build/img/icono2.svg" alt="Precio" loading="lazy">
				<h3>Precio</h3>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto doloribus numquam, eum quas quaerat laudantium culpa est reiciendis nobis deserunt neque, temporibus cum! Facere quibusdam, tempore voluptates veniam illo deleniti?</p>
			</div>

			<div class="icono">
				<img src="build/img/icono3.svg" alt="tiempo" loading="lazy">
				<h3>Tiempo</h3>
				<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Architecto doloribus numquam, eum quas quaerat laudantium culpa est reiciendis nobis deserunt neque, temporibus cum! Facere quibusdam, tempore voluptates veniam illo deleniti?</p>
			</div>
		</div>

		<div class = "seccion contenedor">
			<h1>Casas y Apartamentos en Venta</h1>

			<div class = "contenedor-anuncios">
					
				<?php
					$limite	=	3;
					include 'includes/templates/anuncios.php';
				?>
				
			</div>
			
			<div class="alinear_derecha">
					<a href="anuncios.php" class="boton-verde">Ver Todos</a>
			</div>
		</div>
		
	</main>
	
	<seccion class="contacto">
			<h2>Encuentra tu casa ideal</h2>
			<p>Rellena el formulario de contacto y un acesor se pondra en contacto con tigo</p>
			<a href="contacto.html" class="boton-amarillo">Contacta</a>
	</seccion>

	<div class="contenedor seccion seccion-inferior">

		<section class="blog">
			<h3>Nuestro Blog</h3>

			<article class="entrada-blog">
				<div class="imagen">
					<picture>
						<source srcset="build/img/blog1.webp" type="image/webp">
						<img loading="lazy" src="build/img/blog1.webp">
					</picture>
				</div>

				<div class="texto-entrada">
					<a href="entrada.php">
						<h4>Terraza en el techo de tu casa</h4>
					
						<p>Escrito el: <span>20/102025</span> por: <span>Admin</span></p>
						<P>Consejos para construir una terraza en el techo de tu casa</P>
					</a>
				</div>


			</article>

			<article class="entrada-blog">
				<div class="imagen">
					<picture>
						<source srcset="build/img/blog2.webp" type="image/webp">
						<img loading="lazy" src="build/img/blog2.webp">
					</picture>
				</div>

				<div class="texto-entrada">
					<a href="entrada.php">
						<h4>Guia para la Decoracion de tu hogar</h4>
					
						<p>Escrito el: <span>20/1/2025</span> por: <span>Admin</span></p>
						<P>Moderniza el espacio de tu casa puedes aprende a mejorar los espacion 
							de tu casa</P>
					</a>
				</div>
			</article>
		</section>
		<sectoin class="testimoniales">
			<h3>Testimonios</h3>
			<div class="testimonio">
				<blockquote>
					El personal se comporto de modo profesional, resolviendo todas 
					las dudas y cumpliendo con todas mis expetactivas.
				</blockquote>
				<p>-Juan de la Torre</p>
				
			</div>
		</sectoin>
	</div>

	<?php incluirTemplate('footer');?>

	<script src="build/js/bundle.min.js"></script>
</body>
</html>