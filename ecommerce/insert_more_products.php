<?php
include 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Additional 6 products (mix of hardware and software)
$additional_products = [
    ['name' => 'ROG Strix X570-E', 'description' => 'AMD X570 motherboard with robust power delivery', 'price' => 6500000, 'stock' => 12, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG Ryujin II 360', 'description' => 'Premium AIO cooler with OLED display', 'price' => 4500000, 'stock' => 18, 'category_id' => 1, 'image' => './assets/images/nitor2.png'],
    ['name' => 'ROG Strix XG27AQ', 'description' => '27-inch 4K 144Hz gaming monitor', 'price' => 18000000, 'stock' => 6, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG Falchion', 'description' => '60% compact mechanical keyboard', 'price' => 2500000, 'stock' => 22, 'category_id' => 1, 'image' => './assets/images/nitor2.png'],
    ['name' => 'ROG Chakram X', 'description' => 'Wireless gaming mouse with customizable core', 'price' => 2000000, 'stock' => 28, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG First', 'description' => 'Mobile gaming optimization app', 'price' => 150000, 'stock' => 80, 'category_id' => 2, 'image' => './assets/images/nitor2.png']
];

foreach ($additional_products as $product) {
    $stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$product['name'], $product['description'], $product['price'], $product['stock'], $product['category_id'], $product['image']]);
    echo 'Inserted: ' . $product['name'] . PHP_EOL;
}

echo 'All additional products inserted successfully!';
?>
