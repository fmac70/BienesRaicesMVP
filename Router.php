<?php

namespace   MVC;


class   Router
{
	public	$rutasGet	=	[];
	public	$rutasPost	=	[];

	public	function	get($url, $fn)
	{
		$this->rutasGet[$url]	=	$fn;
		
	}

	public	function	post($url, $fn)
	{
		$this->rutasPost[$url]	=	$fn;
		
	}

	public	function	comprobarRutas()
	{
		session_start();
		$auth	=	$_SESSION['login'] ?? null;

		//	Arreglo para Rutas Protegidas necesita seccion valida
		$rutas_protegidas	=	['/admin', '/propiedades/crear', '/propiedades/actualizar', '/propiedades/eliminar','/vendedores/crear', '/vendedores/actualizar', '/vendedores/elimnar'];
		

		$urlActual	=	$_SERVER['PATH_INFO'] ?? '/';
		$metodo		=	$_SERVER['REQUEST_METHOD'];

		if($metodo === 'GET')
			$fn	= ($this->rutasGet[$urlActual]) ?? null ;
		else
			$fn	= ($this->rutasPost[$urlActual]) ?? null ;

		//	Proteger rutas
		if(in_array($urlActual, $rutas_protegidas) &&	!$auth)
			header('Location:	/');


		if($fn)
		{
			call_user_func($fn, $this);	//Permite llamar a una funcion que no 
										//conozco el nombre y el parametro $this 
										//para acceder a todo los atributos de Router
		}
		else
		{
			debug("pagina no encontrada");
		}

	}

	//Muestra la Vista
	public	function	render($view, $datos = [])
	{
		
		foreach	($datos as $key => $value)
		{
			$$key = $value;
		}
		ob_start();
		include	__DIR__ . "/views/$view.php";
		$contenido	= ob_get_clean();
		include __DIR__ ."/views/layout.php";
	}
}