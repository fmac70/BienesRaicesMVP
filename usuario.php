<?php
	require 'includes/app.php';

	$db	=	conectarDB();

	//Crear email y password
	$email		=	"fmac70@gmail.com";
	$password	=	"123456";

	//Hashear la password
	$passwordHash	=	password_hash($password, PASSWORD_DEFAULT);

	$query		= "INSERT INTO usuarios ( email, password) values ('$email', '$passwordHash')";
	echo "$query";




	//Insertar usuario
	mysqli_query($db, $query);

	//Cerrrar la bbdd
	mysqli_close($db);

?>