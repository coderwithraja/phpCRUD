<?php
class Database {
    public static $conn;

    public static function getConnection() {
        if (Database::$conn == null) {
            Database::$conn = new mysqli("localhost", "root", "Harivarshan@17", "CURD");

            if (Database::$conn->connect_error) {
                die("Connection failed: " . Database::$conn->connect_error);
            }
        }
        return Database::$conn;
    }
}
?>
