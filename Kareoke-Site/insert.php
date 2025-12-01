<?php
    try {
        $dsn = "mysql:host=courses;dbname=z1933561";
        $pdo = new PDO($dsn, "z1933561", "2003Apr28");
    }

    catch (PDOexception $e) {
        echo "Connection to database failed : " . $e->getMessage();
    }
?>

