<?php
function conectarDB() : mysqli {

    $db = new   mysqli('localhost', 'navarrete', 'AlbaClaudia2025&', 'bienesraices_crud');

    if(!$db) {
        echo "Error: No se pudo conectar a MySQL.";
        echo "errno de depuración: " . mysqli_connect_errno();
        echo "error de depuración: " . mysqli_connect_error();
        exit;
    }

    return($db);

 }