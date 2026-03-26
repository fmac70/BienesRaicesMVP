<?php
	$id	=	$_GET['id'];
	$id	=	filter_var($id, FILTER_VALIDATE_INT);
	if(!$id) {
		header('Location: /');
	}
	
	//Importar la conexoin de la  bbdd
	$db	=	conectarDB();

	//Consultar bbdd
	$query	=	"SELECT * FROM propiedades WHERE id = $id";

	//Leer resultados
	$resultado	=	mysqli_query($db, $query);

	if(!$resultado->num_rows)
	{
		header('Location: anuncios.php');
	}
    $propiedad = mysqli_fetch_assoc($resultado);

?>
<h1><?php echo $propiedad['titulo']; ?></h1>

<picture>
	<img loading="lazy" src ="imagen/<?php echo $propiedad['imagen']; ?>" alt = "imagen de la propiedad">
</picture>

		<div class="resumen-propiedad">
			<p class="precio"><?php echo $propiedad['precio']; ?> €</p>
			<ul class="iconos-caracteristicas">
				<li>
					<img class="icono" loading="lazy" src="build/img/icono_wc.svg" alt="icono wc">
					<p><?php echo $propiedad['wc']; ?></p>
				</li>
				<li>
					<img class="icono" loading="lazy" src="build/img/icono_estacionamiento.svg" alt="icono estacionamiento">
					<p><?php echo $propiedad['habitaciones']; ?></p>
				</li>
				<li>
					<img class="icono"  loading="lazy" src="build/img/icono_dormitorio.svg" alt="icono habitaciones">
					<p><?php echo $propiedad['estacionamiento']; ?></p>
				</li>
			</ul>

			<p><?php echo $propiedad['descripcion']; ?></p>

			<p>Aliquam lectus magna, luctus vel gravida nec, iaculis ut augue. Praesent ac enim lorem. Quisque ac dignissim sem, non condimentum orci. Morbi a iaculis neque, ac euismod felis. Fusce augue quam, fermentum sed turpis nec, hendrerit dapibus ante. Cras mattis laoreet nibh, quis tincidunt odio fermentum vel. Nulla facilisi.</p>
</div>
<?php mysqli_close($db);?>