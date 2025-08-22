<?php
namespace App\Models;
use PDO;

class User {
    public static function verifyPassword($email, $password) {
        $user = self::findByEmail($email);
        if (!$user) return false;
        return password_verify($password, $user['password']);
    }

    public static function updatePassword($email, $newPassword) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = ?");
        return $stmt->execute([$hash, $email]);
    }
    public static function findByEmail($email) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public static function create($name, $email, $password, $role = 'user') {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$name, $email, $password, $role]);
    }
}
