<?php

class db {
    private static $host = "localhost";
    private static $db_name = "steibnosehli";
    private static $username = "root";
    private static $password = "";
    private static $conn = null;

    public static function getConnection(): ?PDO {
        if (self::$conn instanceof PDO) {
            return self::$conn;
        }

        try {
            self::$conn = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . self::$db_name,
                self::$username,
                self::$password,
                array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
            );
            self::$conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Erreur de connexion: " . $exception->getMessage();
            return null;
        }

        return self::$conn;
    }
}
?>