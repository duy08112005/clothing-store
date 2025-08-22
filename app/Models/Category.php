<?php
namespace App\Models;
use PDO;

class Category {
    public static function delete($id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }
    public static function create($name, $description, $parent_id, $status) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("INSERT INTO categories (name, description, parent_id, status) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $description, $parent_id ?: null, $status]);
    }

    public static function update($id, $name, $description, $parent_id, $status) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("UPDATE categories SET name = ?, description = ?, parent_id = ?, status = ? WHERE id = ?");
        $stmt->execute([$name, $description, $parent_id ?: null, $status, $id]);
    }
    public static function all() {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->query("
            SELECT c.*, p.name as parent_name 
            FROM categories c 
            LEFT JOIN categories p ON c.parent_id = p.id 
            ORDER BY c.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function find($id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
