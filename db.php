<?php
require_once "config.php";

function conectar() {
    try {
        $conexion = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $conexion;
    } catch (PDOException $e) {
        die(" ERROR DE CONEXIÓN: " . $e->getMessage());
    }
}
?>
