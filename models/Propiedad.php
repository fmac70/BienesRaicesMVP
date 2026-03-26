<?php
namespace	Model;

class	Propiedad extends ActiveRecord
{
	protected	static	$tabla	=	'propiedades';
	protected	static	$columnasDB	=	['id', 'titulo', 'precio', 'imagen', 'descripcion', 
						'habitaciones', 'wc', 'estacionamiento', 'creado', 'vendedor_id'];
	
	public	$id;
	public	$titulo;
	public	$precio;
	public	$imagen;
	public	$descripcion;
	public	$habitaciones;
	public	$wc;
	public	$estacionamiento;
	public	$creado;
	public	$vendedor_id;

	public	function __construct($args=[])
	{
		$this->id				=	$args['id'] ?? null;
		$this->titulo			=	$args['titulo'] ?? '';
		$this->precio			=	$args['precio'] ?? '';
		$this->imagen			=	$args['imagen'] ?? '';
		$this->descripcion		=	$args['descripcion'] ?? '';
		$this->habitaciones		=	$args['habitaciones'] ?? '';
		$this->wc				=	$args['wc'] ?? '';
		$this->estacionamiento	=	$args['estacionamiento'] ?? '';
		$this->creado			=	date('Y/m/d');
		$this->vendedor_id		=	$args['vendedor_id'] ?? '';


	}

	public	function	validar()
	{
		//comprueba que el formulario está reclleno

		if(!$this->titulo) 			{self::$errores[] = 'Debes añadir un titulo';}
		if(!$this->precio) 			{self::$errores[] = 'El precio es obligatorio';}
		if(!$this->descripcion) 	{self::$errores[] = 'La descripcion es obligatorioa min. 50 caracteres';}
		if(!$this->habitaciones) 	{self::$errores[] = 'Debes añadir una habitación';}
		if(!$this->wc) 				{self::$errores[] = 'Debes añadir un wc';}
		if(!$this->estacionamiento) {self::$errores[] = 'Debes añadir un estacionamiento';}
		if(!$this->vendedor_id) 	{self::$errores[] = 'Debes añadir un vendedor';}
		if(!$this->imagen)		 	{self::$errores[] = 'Debes añadir un fichero';}
		//if($this->imagen['size'] > $maxsizefile ) {self::$errores[] = 'Tamaño del fichero demasiado grande max. 1Mg';}
		return self::$errores;
	}
}