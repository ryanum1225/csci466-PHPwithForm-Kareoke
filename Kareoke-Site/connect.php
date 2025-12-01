<?php

require 'config.php';

function connect($host, $db, $user, $password)
{
    $dsn = "mysql:host=$host;dbname=$db";

    try {
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

		return new PDO($dsn, $user, $password, $options);
    } 

    catch (PDOexception $e) {
        die("Unable to connect to the database: " . $e->getMessage());
    }
}

return connect($host, $db, $user, $password);