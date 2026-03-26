<?php
	require 'includes/app.php';
	$db			=	conectarDB();
	$errores	=	[];

	if($_SERVER['REQUEST_METHOD'] === 'POST')
	{
		$email		=	mysqli_real_escape_string($db, filter_var($_POST['email'], FILTER_VALIDATE_EMAIL));
		$password	=	mysqli_real_escape_string($db,  $_POST['password']);

		if(!$email)
			$errores[]	=	"El email es obligatorio o no es valido";
			
		if(!$password)
			$errores[]	=	"El password es obligatorio";
			
		if(empty($errores)){
			//Revisar si el usuario exitste
			$query		=	"SELECT * FROM usuarios WHERE email = '$email'";
			$resultado	=	mysqli_query($db, $query);
			
			//var_dump ($resultado);
			//exit;
			if ($resultado->num_rows)
			{
				$usuario 	=	mysqli_fetch_assoc($resultado);
				$aut		=	password_verify($password, $usuario['password']);
				if($aut) {
					session_start();
					$_SESSION['usuario']		= $usuario['email'];
					$_SESSION['login']			=	$aut;
					//var_dump($_SESSION);
					header('Location: /admin/index.php');
					

				}else {
					$errores[]	=	"El passwor es Incorrecto";
				}
				
			}else{
				$errores[]	=	"Elusuario no existe";
				//echo "usuario noautenticado";

			}

		}
	}
?>


<?php
	//require 'includes/funciones.php';
	//$inicio =	true;
	incluirTemplate('header');
?>

	<main class="contenedor seccion contenido-centrado">
		<h1>Iniciar Session</h1>
       
		<?php
			foreach($errores as $error ) : ?>
			<div class="alerta error">
				<?php echo $error; ?>
			</div>
		<?php endforeach; ?>

	<form method ="POST" class="formulario">
		 <fieldset>
				<legend>Email y Password </legend>

				<label for="email">Email</label>
				<input type="email" name = "email" placeholder="Tu email" id="email">

				<label for="password">Clave</label>
				<input type="password" name = "password" id="password">

			</fieldset>
			<input type="submit" value="Iniciar Session" class = "boto boton-verde">
	</fomr>

	</main>


	<?php incluirTemplate('footer');?>

	<script src="build/js/bundle.min.js"></script>
</body>
</html>