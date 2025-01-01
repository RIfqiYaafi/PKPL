<?php
// Konfigurasi database
$servername = "localhost";
$username = "root"; // Ganti sesuai dengan username database Anda
$password = ""; // Ganti sesuai dengan password database Anda
$dbname = "coffeshop"; // Ganti sesuai dengan nama database Anda

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Data menu
$menu_items = [
    [
        'name' => 'The Misch',
        'description' => 'Teh Oolong Klasik Dengan Perpaduan Krim Lemon.',
        'price' => 28000.00,
        'image' => 'image/menu-4.png',
        'category_id' => 1
    ],
    [
        'name' => 'Strato Wave',
        'description' => 'Shakerato Dengan Sirup Strawberry Lemon Espresso.',
        'price' => 28000.00,
        'image' => 'image/menu-1.png',
        'category_id' => 1
    ],
    [
        'name' => 'Lahaina',
        'description' => 'Sirup Mangga Dengan Perpaduan Sirup Curacau Yang Segar.',
        'price' => 23000.00,
        'image' => 'image/menu-2.png',
        'category_id' => 1
    ],
    [
        'name' => 'Major Mayor',
        'description' => 'Perpaduan Espresso dan Syrup Rum Dengan Foam Jeruk.',
        'price' => 28000.00,
        'image' => 'image/menu-3.png',
        'category_id' => 1
    ],
    [
        'name' => 'Cwi Mie Spesial',
        'description' => 'Daging ayam cincang berbumbu, Bakso atau pangsit goreng, Tauge dan daun bawang.',
        'price' => 18000.00,
        'image' => 'image/menu-5.png',
        'category_id' => 2
    ],
    [
        'name' => 'Nasi Panggang Sampean',
        'description' => 'Nasi + Ayam + Keju Melty + Pilihan Saus.',
        'price' => 30000.00,
        'image' => 'image/menu-6.png',
        'category_id' => 2
    ],
];

// Masukkan data ke tabel
foreach ($menu_items as $item) {
    $stmt = $conn->prepare("INSERT INTO menu_items (name, description, price, image, category_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("ssdsi", $item['name'], $item['description'], $item['price'], $item['image'], $item['category_id']);
    
    if ($stmt->execute()) {
        echo "Menu item " . $item['name'] . " inserted successfully.<br>";
    } else {
        echo "Error inserting " . $item['name'] . ": " . $stmt->error . "<br>";
    }
}

// Tutup koneksi
$conn->close();
?>
