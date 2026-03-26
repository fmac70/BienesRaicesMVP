<?php
	//Importar la conexoin de la  bbdd
	$db	=	conectarDB();

	//Consultar bbdd
	$query	=	"SELECT * FROM propiedades LIMIT $limite ";

	//Leer resultados
	$resultado	=	mysqli_query($db, $query);
?>


<?php while($propiedad = mysqli_fetch_assoc($resultado)): ?>

	<div class="anuncio">
		<img loading="lazy" src ="imagen/<?php echo $propiedad['imagen']; ?>" alt = "anuncio">
			
			<div class="contenido-anuncio">
						<h3><?php echo $propiedad['titulo']; ?></h3>
						<p><?php echo $propiedad['descripcion']; ?></p>
						<p class="precio"><?php echo $propiedad['precio']; ?> €</p>
						<ul class="icono-caracteristicas">
							<li>
								<img src="build/img/icono_wc.svg" loading="lazy">
								<p><?php echo $propiedad['wc']; ?></p>
							</li>
							<li>
								<img src="build/img/icono_dormitorio.svg" loading="lazy">
								<p><?php echo $propiedad['habitaciones']; ?></p>
							</li>
							<li>
								<img src="build/img/icono_estacionamiento.svg" loading="lazy">
								<p><?php echo $propiedad['estacionamiento']; ?></p>
							</li>
						</ul>
						<a href="anuncio.php?id=<?php echo $propiedad['id']; ?>" class="boton-amarillo-block">Ver Propiedad</a>
					</div>
			</div>
<?php endwhile; ?>

<?php mysqli_close($db);?>