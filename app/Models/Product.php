<?php
namespace App\Models;
use PDO;

class Product {
    // Tìm kiếm & lọc sản phẩm
    public static function searchAndFilter($params = [], $page = 1, $limit = 9) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $where = [];
        $values = [];
        // Tìm kiếm theo tên
        if (!empty($params['q'])) {
            $where[] = "name LIKE ?";
            $values[] = "%" . $params['q'] . "%";
        }
        // Lọc theo danh mục
        if (!empty($params['category_id'])) {
            $where[] = "category_id = ?";
            $values[] = $params['category_id'];
        }
        // Lọc theo giá
        if (!empty($params['price'])) {
            if ($params['price'] == '<200') {
                $where[] = "price < 200000";
            } elseif ($params['price'] == '200-500') {
                $where[] = "price >= 200000 AND price <= 500000";
            } elseif ($params['price'] == '>500') {
                $where[] = "price > 500000";
            }
        }
        // Lọc theo đánh giá (chỉ nếu cột rating tồn tại)
        if (!empty($params['rating'])) {
            // Kiểm tra cột rating có tồn tại không
            $check = $db->query("SHOW COLUMNS FROM products LIKE 'rating'");
            if ($check->fetch()) {
                $where[] = "rating >= ?";
                $values[] = $params['rating'];
            }
        }
        $whereSql = $where ? ("WHERE " . implode(" AND ", $where)) : "";
        // Đếm tổng
        $countStmt = $db->prepare("SELECT COUNT(*) as total FROM products $whereSql");
        $countStmt->execute($values);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        // Lấy dữ liệu phân trang
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM products $whereSql LIMIT ? OFFSET ?";
        $stmt = $db->prepare($sql);
        foreach ($values as $k => $v) {
            $stmt->bindValue($k+1, $v);
        }
        $stmt->bindValue(count($values)+1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(count($values)+2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return [
            'data' => $products,
            'total' => $total,
            'per_page' => $limit,
            'current_page' => $page,
            'last_page' => ceil($total / $limit),
            'has_next' => $page < ceil($total / $limit),
            'has_prev' => $page > 1
        ];
    }
    public static function all() {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function paginate($page = 1, $limit = 9) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        
        // Calculate offset
        $offset = ($page - 1) * $limit;
        
        // Get total count
        $countStmt = $db->query("SELECT COUNT(*) as total FROM products");
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get paginated products
        $stmt = $db->prepare("SELECT * FROM products LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'data' => $products,
            'total' => $total,
            'per_page' => $limit,
            'current_page' => $page,
            'last_page' => ceil($total / $limit),
            'has_next' => $page < ceil($total / $limit),
            'has_prev' => $page > 1
        ];
    }

    public static function findByCategory($category_id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        $stmt = $db->prepare("SELECT * FROM products WHERE category_id = ?");
        $stmt->execute([$category_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function findByCategoryPaginated($category_id, $page = 1, $limit = 9) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"
        ]);
        
        // Calculate offset
        $offset = ($page - 1) * $limit;
        
        // Get total count for this category
        $countStmt = $db->prepare("SELECT COUNT(*) as total FROM products WHERE category_id = ?");
        $countStmt->execute([$category_id]);
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get paginated products for this category
        $stmt = $db->prepare("SELECT * FROM products WHERE category_id = ? LIMIT ? OFFSET ?");
        $stmt->bindValue(1, $category_id, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'data' => $products,
            'total' => $total,
            'per_page' => $limit,
            'current_page' => $page,
            'last_page' => ceil($total / $limit),
            'has_next' => $page < ceil($total / $limit),
            'has_prev' => $page > 1
        ];
    }

    public static function create($name, $description, $price, $image, $category_id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"]);
        $stmt = $db->prepare("INSERT INTO products (name, description, price, image, category_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $image, $category_id]);
    }

    public static function update($id, $name, $description, $price, $image, $category_id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"]);
        $stmt = $db->prepare("UPDATE products SET name=?, description=?, price=?, image=?, category_id=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $image, $category_id, $id]);
    }

    public static function delete($id) {
        $db = new PDO("mysql:host=localhost;dbname=clothing;charset=utf8mb4", "root", "12345678", [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'utf8mb4'"]);
        $stmt = $db->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$id]);
    }
}