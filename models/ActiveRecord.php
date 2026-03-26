<?php
namespace	Model;

//use Stringable;

class	ActiveRecord
{
	//Base de datos
	protected	static	$tabla	=	'';
	protected	static	$db;
	protected	static	$columnasDB	=	[];
	
	
	//Errores
	protected	static	$errores = [];

	//Definir laconexión a la BD
	public	static	function setDB($database)
	{
		self::$db	=	$database;
	}


	public	function	guardar()
	{
		
		if( !is_null ($this->id) )
		{
			$this->actualizar();	//actualizamos un registro
		}else{
			$this->crear();	//Creamos un nuevo registro
		}

	}

	public	function	actualizar()
	{
		$atributos = $this->sanitizarAtributos();
		$valores	=	[];
		foreach($atributos as $key => $value)
		{
			$valores[] =	"$key='$value'";
		}

		$query	=	"UPDATE " . static::$tabla . " SET ";
		$query	.=	join(', ', $valores);
		$query	.=	" WHERE id = '" . self::$db->escape_string($this->id) . "' ";
		$query	.=	" LIMIT 1";


		$resultado	=	self::$db->query($query);
		if($resultado) 
			header('Location: /admin?resultado=2');
	}

	public	function	crear()
	{
		//satinizar los datos
		$atributos = $this->sanitizarAtributos();
		
		$campos	=	join(', ', array_keys($atributos));
		$values	=	join("', '", array_values($atributos));
		$query	= "INSERT INTO " . static::$tabla . " ($campos) VALUES ('$values')";
		//debug($query);
		$resultado	=	self::$db->query($query);
		if($resultado) 
			header('Location: /admin?resultado=1');
	}

	public	function	eliminar()
	{
		//$query = "DELETE FROM " . 'propiedades' . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
		$query = "DELETE FROM " . static::$tabla . " WHERE id = " . self::$db->escape_string($this->id) . " LIMIT 1";
		//debug($query);
		$resultado	=	self::$db->query($query);
		if($resultado)
		{
			$this->borrarImagen();
			
			header('Location: /admin?resultado=3');
		}
			
		
	}


	public	function	atributos()
	{
		$atributos	= [];
		foreach(static::$columnasDB as $columna)
		{
			if($columna === 'id') continue;
			$atributos[$columna] =	$this->$columna;
		}
		
		return $atributos;
	}

	public	function	sanitizarAtributos()
	{
		$atributos	= $this->atributos();
		$sanitizado	= [];
		
		foreach($atributos as $key => $value)
		{
			$sanitizado[$key]	=	self::$db->escape_string($value);
			//echo $key . ": " . self::$db->escape_string($value) . "<br>";
			//$sanitizando[$key]	=	$value;

		}
		
		return $sanitizado;
	}

	// Validación
	public	static	function getErrores()
	{
		
		return static::$errores;
	}

		public	function	validar()
	{
		//comprueba que el formulario está reclleno
		static::$errores	=	[];
		return static::$errores;
	}

	public	function	setImagen($imagen)
	{
		//Elimina la imagen previa
		if(!is_null($this->id)) //Si existe id es que es una actualización y no un nueva propiedad
		{
			$this->borrarImagen();
		}

		//Asigna al atributo imagen el nombre de la nueva imagen.
		if($imagen)
			$this->imagen	=	$imagen;
	}

	public	function	borrarImagen()
	{
		//debug($this->imagen);
		$existeFile	=file_exists(CARPETA_IMAGENES . $this->imagen);
		//debug($existeFile);
			if ($existeFile)
				unlink(CARPETA_IMAGENES . $this->imagen);

	}
	//Listar todas la propiedades
	public	static	function	all()
	{
		$query 		= "SELECT * FROM " . static::$tabla . "  order by id desc"; 
		//debug($query);
		$resultado	=	self::consultarSQL($query);
		return	$resultado;
	}

	//Listar un numero determinado de propiedades
	public	static	function	get($cantidad)
	{
		$query 		= "SELECT * FROM " . static::$tabla . "  order by id desc LIMIT " . $cantidad; 
		//debug($query);
		$resultado	=	self::consultarSQL($query);
		return	$resultado;
	}


	public	static	function	find($id)
	{
		$query	= "Select * from ". static::$tabla . " where id = $id";
		//debug($query);
		$resultado	=	self::consultarSQL($query);
		return array_shift( $resultado ) ;
	}


	public	static	function	consultarSQL($query)
	{
		//Consultar la bbdd
		$resultado	=	self::$db->query($query);
		//Iterar el resultado
		$array	=	[];
		while($registro	=	$resultado->fetch_assoc())
		{
			$array[]	=	static::crearObjeto($registro);
		}
		
		//Liberar la memoria
		$resultado->free();
		//Devolver el resultado
		return	$array;
	}

	protected	static	function	crearObjeto($registro)
	{
		$objeto	=	new	static; //Crear un nuevo objeto de la clase padre obsea propiedad
		//debug($objeto);

		foreach($registro as $key=>$value)
		{
			if(property_exists($objeto, $key ))
			{
				$objeto->$key = $value;
			}
		}
		return	$objeto;

	}

	//Sincroniza los datos actulizados con los datos en memoria de propiedad

	public	function	sincronizar($args = [])
	{
		foreach ($args as $key => $value)
		{
			if (property_exists($this, $key) && !is_null($value))
				$this->$key	=	$value;
		}
	}	

}