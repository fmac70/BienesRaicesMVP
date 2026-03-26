<?php
	require 'includes/app.php';
	$inicio =	true;
	incluirTemplate('header');
?>

	<main class="contenedor seccion">
		<h1>Conoce Sobre Nostros</h1>
		<div class = contenido-nosotros>
			<div class="imagen">
				<picture>
					<source srcset="build/img/nosotros.webp" type="imagen/webp">
					<img loading="lazy"  src="build/img/nosotros.webp">
				</picture>
			</div>	

			<div class="texto-nosotros">
				<blockquote>25 Años de Experiencia</blockquote>
				<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aut velit repellendus dolorem culpa 
					deleniti vero optio unde iusto eveniet mollitia maiores reprehenderit quidem amet, perspiciatis 
					eius non molestiae rerum nam.
					Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aut velit repellendus dolorem culpa 
					deleniti vero optio unde iusto eveniet mollitia maiores reprehenderit quidem amet, perspiciatis 
					eius non molestiae rerum nam.
				</p>
				<p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aut velit repellendus dolorem culpa 
					deleniti vero optio unde iusto eveniet mollitia maiores reprehenderit quidem amet, perspiciatis 
					eius non molestiae rerum nam.
					Lorem ipsum dolor sit, amet consectetur adipisicing elit. Aut velit repellendus dolorem culpa 
					deleniti vero optio unde iusto eveniet mollitia maiores reprehenderit quidem amet, perspiciatis 
					eius non molestiae rerum nam.
				</p>
				
				
			</div>
		</div>
	</main>
	<section class="contenedor seccion">
        <h1>Más Sobre Nosotros</h1>

        <div class="iconos-nosotros">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="Icono seguridad" loading="lazy">
                <h3>Seguridad</h3>
                <p>Possimus, suscipit repudiandae. Autem deserunt aliquid deleniti sit minus consectetur obcaecati molestiae dolorem natus dolores reiciendis tempore, explicabo cum nobis laudantium. Voluptates?</p>
            </div>
            <div class="icono">
                <img src="build/img/icono2.svg" alt="Icono Precio" loading="lazy">
                <h3>Precio</h3>
                <p>Possimus, suscipit repudiandae. Autem deserunt aliquid deleniti sit minus consectetur obcaecati molestiae dolorem natus dolores reiciendis tempore, explicabo cum nobis laudantium. Voluptates?</p>
            </div>
            <div class="icono">
                <img src="build/img/icono3.svg" alt="Icono Tiempo" loading="lazy">
                <h3>A Tiempo</h3>
                <p>Possimus, suscipit repudiandae. Autem deserunt aliquid deleniti sit minus consectetur obcaecati molestiae dolorem natus dolores reiciendis tempore, explicabo cum nobis laudantium. Voluptates?</p>
            </div>
        </div>
    </section>

	<?php incluirTemplate('footer');?>
	<script src="build/js/bundle.min.js"></script>
</body>
</html>