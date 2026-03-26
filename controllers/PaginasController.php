<?php

namespace   Controllers;
use	MVC\Router;
use	Model\Propiedad;

class   PaginasController
{
	public static function  index(Router $router)
	{
		$propiedades	=	Propiedad::get(3);
		$inicio			=	true;

		$router->render('paginas/index', 
		[
			'propiedades' => $propiedades,
			'inicio'	=> $inicio
		] );
	}

	 public static function  anuncios()
	{
		echo ("Desde pagina controler anuncios");
	}

	public static function  contacto(Router $router)
	{
		if($_SERVER['REQUEST_METHOD'] === 'POST')
		{
			$respuestas	= $_POST['contacto'];
			
			//paso valores de contacto y envio el email 
			$contenido	=	'<html>';
			$contenido	.=	'<p>tienen un nuevo mensaje</p>';
			$contenido	.=	'<p>Nombre: ' .  $respuestas['nombre'] . ' </p>';
			$contenido	.=	'<p>email: ' .  $respuestas['email'] . ' </p>';
			$contenido	.=	'</html>';
			echo $contenido;
		}

		$router->render('paginas/contacto');
			
	}

	 public static function  entrada(Router $router)
	{
		$router->render('paginas/entrada');
	}

	public static function  nosotros(Router $router)
	{
		$router->render('paginas/nosotros');
	}

	 public static function  blog(Router $router)
	{
		$router->render('paginas/blog');
	}
	
	 public static function  propiedades(Router $router)
	{
		$propiedades	= Propiedad::all();
		$router->render('paginas/propiedades', 
		[
			'propiedades' => $propiedades
		] );
	}

	public static function  propiedad(Router $router)
	{
		
		if($_SERVER['REQUEST_METHOD'] === 'GET')
		{
			$id	= validarORedireccional('/propiedades');
			$propiedad	= Propiedad::find($id);
			
			$router->render('paginas/propiedad', 
			[
				'propiedad' => $propiedad
			] );
		}

	}
}