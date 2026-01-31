<?php
class ProductModel {
  public function __construct(private PDO $db) {}

  public function countAll(): int {
    return (int)$this->db->query("SELECT COUNT(*) FROM products")->fetchColumn();
  }

  public function getPage(int $limit, int $offset): array {
    $sql = "SELECT * FROM products ORDER BY id DESC LIMIT :l OFFSET :o";
    $st = $this->db->prepare($sql);
    $st->bindValue(':l', $limit, PDO::PARAM_INT);
    $st->bindValue(':o', $offset, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
  }

  public function find(int $id): ?array {
    $st = $this->db->prepare("SELECT * FROM products WHERE id=?");
    $st->execute([$id]);
    $row = $st->fetch();
    return $row ?: null;
  }

  public function insert(string $name, float $price, ?string $image): void {
    $st = $this->db->prepare("INSERT INTO products(name, price, image) VALUES(?,?,?)");
    $st->execute([$name, $price, $image]);
  }

  public function update(int $id, string $name, float $price, ?string $image): void {
    $st = $this->db->prepare("UPDATE products SET name=?, price=?, image=? WHERE id=?");
    $st->execute([$name, $price, $image, $id]);
  }

  public function delete(int $id): void {
    $st = $this->db->prepare("DELETE FROM products WHERE id=?");
    $st->execute([$id]);
  }
}
