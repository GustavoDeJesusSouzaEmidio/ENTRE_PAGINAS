<?php
class Database
{
    private static $conn = null;

    public static function getConnection()
    {
        if (self::$conn === null) {
        $host = "sql309.infinityfree.com";
$db   = "if0_43568518_entre_paginas";
$user = "if0_43568518";
$pass = "15072009Hbr";
            try {
                self::$conn = new PDO(
                    "mysql:host=$host;dbname=$db;charset=utf8mb4",
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                    ]
                );
            } catch (PDOException $e) {
                // Mostra o motivo real enquanto estiver testando (apague depois)
                die("Erro ao conectar ao banco de dados: " . $e->getMessage());
            }
        }
        return self::$conn;
    }
}
