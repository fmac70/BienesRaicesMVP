<?php

namespace	Controllers;
use MVC\Router;
use Model\Propiedad;
use Model\Vendedor;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager as Image;



class	PropiedadController
{
	public	static	function	index(Router $router)
	{
		$propiedades	= Propiedad::all();
		$vendedores		= Vendedor::all();
		$resultado	=	$_GET['resultado'] ?? null;
		$router->render('propiedades/admin', [
			'propiedades'	=>	$propiedades,
			'resultado'		=>	$resultado,
			'vendedores'	=>	$vendedores
		]);
	}

	public	static	function	crear(Router $router)
	{
		$propiedad		=	new Propiedad;
		$vendedores		= 	Vendedor::all();
		$errores 		=	Propiedad::getErrores();

		if($_SERVER['REQUEST_METHOD']	=== 'POST')
		{
			$propiedad	=	new Propiedad($_POST['propiedad']);

			//GENERAR NOMBRE ÚNICO
			$nombreImagen = md5( uniqid(rand(), true)) . ".jpg";
			
			//if($_FILES['propiedad']['tmp_name']['imagen'])
			if($_FILES['propiedad']['tmp_name']['imagen'])
			{
				$manager	=	new	Image(Driver::class);
				$imagen		=	$manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600);
				//$imagen		=	Image::make($_FILES['propiedad']['tmp_name']['imagen'])->fit(800,600);
				$propiedad->setImagen($nombreImagen);
			}
			$errores	=	$propiedad->validar();

			if(empty($errores))
			{

				// ** SUBIDA DE ARCHIVO **/
				//Crear carpeta si no existe
				if(!is_dir(CARPETA_IMAGENES)) {
					mkdir(CARPETA_IMAGENES);
				}

				//Subir Archvio con Intervention Images
				$imagen->save(CARPETA_IMAGENES . $nombreImagen);

				$propiedad->guardar();

			}      
		}

		$router->render('propiedades/crear', [
			'propiedades'	=>	$propiedades,
			'vendedores'	=>	$vendedores,
			'errores'		=>	$errores
		]);
	}

	public	static	function	actualizar(Router $router)
	{
		$id	=	validarORedireccional('/admin');	//	LLamo a la funcion para comprobar que el id es valido
		$propiedad	=	Propiedad::find($id);
		$errores	=	Propiedad::getErrores();
		$vendedores		= 	Vendedor::all();

		//	Metodo post para actualizar
		if($_SERVER['REQUEST_METHOD'] == 'POST')
			{
				$args	=	$_POST['propiedad'];
				$propiedad->sincronizar($args);
				$errores = $propiedad->validar();

				//GENERAR NOMBRE ÚNICO
				$nombreImagen = md5( uniqid(rand(), true)) . ".jpg";
				if($_FILES['propiedad']['tmp_name']['imagen'])
				{
					$manager	=	new	Image(Driver::class);
					$imagen		=	$manager->read($_FILES['propiedad']['tmp_name']['imagen'])->cover(800, 600);
					$propiedad->setImagen($nombreImagen);
				}

				if(empty($errores))
				{
					if($_FILES['propiedad']['tmp_name']['imagen'])
					{
						$imagen->save(CARPETA_IMAGENES . $nombreImagen);
					}
					//almacenar la imagen
					$propiedad->guardar();
				}      
			}

		$router->render('/propiedades/actualizar', [
			'propiedad' => $propiedad,
			'errores'	=> $errores,
			'vendedores'=> $vendedores

		]);
	}

	public	static	function	eliminar(Router $router)
	{
		//	Metodo post para actualizar
		if($_SERVER['REQUEST_METHOD'] === 'POST')
		{
			$id = $_POST['id'];
			$id = filter_var($id, FILTER_VALIDATE_INT);
			if($id)
			{
				$tipo	=	$_POST['tipo'];
				if(validarTipoContenido($tipo))
				{
					$propiedad	=	Propiedad::find($id);
					$propiedad->eliminar();
				}
			}

		}
	}
}