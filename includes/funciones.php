<?php
define('TEMPLATE_URL', __DIR__ . '/templates');
define('FUNCIONES_URL', __DIR__ . 'funciones.php');
define('CARPETA_IMAGENES', $_SERVER['DOCUMENT_ROOT'] . '/imagen/');



function incluirTemplate( string $nombre, bool $inicio = false )
{
	include TEMPLATE_URL . "/$nombre.php";
}

function    estaAutenticado() :bool
{
	//	Comprobación de usuario autenticado
	session_start();
	$auth    =   $_SESSION['login'];
	if($auth)
		return true;

	return  false;
}

function    debug ($variable)
{
	echo "<pre>";
	var_dump($variable);
	echo "</pre>";
	exit;
}

//	Escapa / Sanitizar el HTML
function	s($html)	:	string
{
	$s	=	htmlspecialchars($html);
	return $s;
}

// Valida tipo de Contenido
function	validarTipoContenido($tipo)
{
	$tipos	=	['vendedor', 'propiedad'];
	return in_array($tipo, $tipos);
}

function	mostrarNotificacion($codigo)
{
	$mensaje	=	'';
	switch($codigo)
	{
		case	1:
			$mensaje	=	'Creado correctamente';
			break;
		case	2:
			$mensaje	=	'Actualizado correctamente';
			break;
		case	3:
			$mensaje	=	'Eliminado correctamente';
			break;
		default:
			$mensaje	=	false;
			break;
	}
	return	$mensaje;
}

function	validarORedireccional($url)
{
	//	Validar la url por el  id  valido
	$id	=	$_GET['id'];
	$id	=	filter_var($id, FILTER_VALIDATE_INT);
	if(!$id) {
		header("Location: $url");
	}
	return ($id);
}