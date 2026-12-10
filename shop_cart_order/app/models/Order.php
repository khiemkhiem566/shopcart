<?php
class Order {
    public function __construct(private PDO $db) {}
    public function create(string $name, float $total): int {
        $stmt = $this->db->prepare(
            "INSERT INTO orders (customer_name, total_amount, created_at) VALUES (?, ?, NOW())"
        );
        $stmt->execute([$name, $total]);
        return (int)$this->db->lastInsertId();
    }
}
