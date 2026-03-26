<?php
	require '../../includes/app.php';
	use	App\Vendedor;

	if(!estaAutenticado())
			header('Location: /');

	$vendedor	=	new	Vendedor;
	$errores = Vendedor::getErrores();

	if($_SERVER['REQUEST_METHOD'] == 'POST')
	{
		//Crear nuevo objeto vendedor
		$vendedor	=	new	Vendedor($_POST['vendedor']);
		
		//Validar campos
		$errores	=	$vendedor->validar();

		//Si no hay errores
		if	(empty($errores))
		{
			$vendedor->guardar();
		}


	}

	incluirTemplate('header');
?>

<main class="contenedor seccion">
		<h1>Añadir Vededor/a</h1>
		<a href="/admin/" class="boton boton-verde">Volver</a>

		<?php foreach($errores as $error): ?>
		<div class = "alerta error">
			<?php echo $error; ?>
			
		</div>

		<?php endforeach; ?>

		<form class="formulario" method="POST" acction="/admin/vendedores/crear.php">
			<?php include '../../includes/templates/formulario_vendedores.php' ?>
            
            <input type="submit" class="boton boton-verde" value="Registrar Vendedor"> 	
        </form>
		  
        
        <a href="/admin/" class="boton boton-verde">Volver</a>
	</main>


	<?php incluirTemplate('footer');?>

	<script src="/build/js/bundle.min.js"></script>
</body>
</html>