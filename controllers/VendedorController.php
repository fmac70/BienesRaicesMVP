<?php

namespace	Controllers;

use MVC\Router;
use	Model\Vendedor;

class	VendedorController
{
	public	static	function	crear(Router $router)
	{
		
		$errores	=	Vendedor::getErrores();
		$vendedor	=	new Vendedor;

		if($_SERVER['REQUEST_METHOD']	===	'POST')
		{
			$vendedor	=	new	Vendedor($_POST['vendedor']);
			$errores	=	$vendedor->validar();
			//Si no hay errores
			if	(empty($errores))
			{
				$vendedor->guardar();
			}
			
		}

		$router->render('vendedores/crear', [
			'errores'	=>	$errores,
			'vendedor'	=>	$vendedor
		]);
	}

	public	static	function	actualizar(Router $router)
	{
		$errores	=	Vendedor::getErrores();
		$id			=	validarORedireccional('/admin');
						

		//Datos del vendedor a actualizar
		$vendedor	=	Vendedor::find($id);

		$router->render('vendedores/actualizar', [
			'errores'	=>	$errores,
			'vendedor'	=>	$vendedor
		]);

		if($_SERVER['REQUEST_METHOD'] == 'POST')
		{
			// Asignar los valores
			$args	=	$_POST['vendedor'];
			$vendedor->sincronizar($args);
			$errores =	$vendedor->validar();
			if(empty($errores))
				$vendedor->guardar();
		}
	}

	public	static	function	eliminar()
	{
		if($_SERVER['REQUEST_METHOD'] === 'POST')
		{
			
			//Validar Id del vendedor a eliminar
			$id	=	$_POST['id'];
			$id	=	filter_var($id, FILTER_VALIDATE_INT);
			
			
			if($id)
			{
				$tipo	= $_POST['tipo'];
				$vendedor	= Vendedor::find($id);
				$vendedor->eliminar();
			}



		}
	}
}
