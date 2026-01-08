<?php
include 'config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Initial 12 ROG products (6 hardware + 6 software)
$products = [
    // Hardware products
    ['name' => 'ROG Strix RTX 4090', 'description' => 'Ultimate gaming GPU with 24GB GDDR6X', 'price' => 35000000, 'stock' => 5, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG Strix RTX 4080', 'description' => 'High-end gaming GPU with 16GB GDDR6X', 'price' => 25000000, 'stock' => 8, 'category_id' => 1, 'image' => './assets/images/nitor2.png'],
    ['name' => 'ROG Maximus Z790 Hero', 'description' => 'Intel Z790 motherboard with premium features', 'price' => 12000000, 'stock' => 10, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG Strix GeForce RTX 4070 Ti', 'description' => 'Powerful GPU for 1440p gaming', 'price' => 18000000, 'stock' => 12, 'category_id' => 1, 'image' => './assets/images/nitor2.png'],
    ['name' => 'ROG Crosshair X670E Hero', 'description' => 'AMD X670E motherboard for enthusiasts', 'price' => 10000000, 'stock' => 15, 'category_id' => 1, 'image' => './assets/images/linux.png'],
    ['name' => 'ROG Strix LC II 360', 'description' => 'All-in-one liquid cooler with OLED display', 'price' => 4000000, 'stock' => 20, 'category_id' => 1, 'image' => './assets/images/nitor2.png'],

    // Software products
    ['name' => 'Armoury Crate', 'description' => 'Unified software for ROG ecosystem', 'price' => 0, 'stock' => 100, 'category_id' => 2, 'image' => './assets/images/linux.png'],
    ['name' => 'GameFirst VI', 'description' => 'Network optimization software', 'price' => 500000, 'stock' => 50, 'category_id' => 2, 'image' => './assets/images/nitor2.png'],
    ['name' => 'Sonic Studio III', 'description' => 'Audio enhancement software suite', 'price' => 300000, 'stock' => 75, 'category_id' => 2, 'image' => './assets/images/linux.png'],
    ['name' => 'Aura Creator', 'description' => 'RGB lighting control software', 'price' => 200000, 'stock' => 60, 'category_id' => 2, 'image' => './assets/images/nitor2.png'],
    ['name' => 'ROG Live Service', 'description' => 'Cloud gaming and streaming service', 'price' => 150000, 'stock' => 90, 'category_id' => 2, 'image' => './assets/images/linux.png'],
    ['name' => 'AI Suite 3', 'description' => 'System monitoring and optimization', 'price' => 250000, 'stock' => 70, 'category_id' => 2, 'image' => './assets/images/nitor2.png']
];

foreach ($products as $product) {
    $stmt = $conn->prepare('INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$product['name'], $product['description'], $product['price'], $product['stock'], $product['category_id'], $product['image']]);
    echo 'Inserted: ' . $product['name'] . PHP_EOL;
}

echo 'All initial products inserted successfully!';
?>
