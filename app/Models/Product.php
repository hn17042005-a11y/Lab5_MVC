<?php
namespace App\Models;

class Product extends BaseModel {

    public function all() {
        $sql = "SELECT * FROM products";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
    public function find($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(\PDO::FETCH_ASSOC);
}
    public function insert($data) {
    $stmt = $this->pdo->prepare(
        "INSERT INTO products(name, price, description) VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $data['name'],
        $data['price'],
        $data['description']
    ]);
}
    public function update($id, $data) {
    $stmt = $this->pdo->prepare(
        "UPDATE products SET name=?, price=?, description=? WHERE id=?"
    );
    $stmt->execute([
        $data['name'],
        $data['price'],
        $data['description'],
        $id
    ]);
}

}
