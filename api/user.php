<?php
// Konfigurasi database
$servername = "localhost";
$username = "root"; // Ganti dengan username database Anda
$password = ""; // Ganti dengan password database Anda
$dbname = "coffeshop"; // Ganti dengan nama database Anda

// Koneksi ke database
$conn = new mysqli($servername, $username, $password, $dbname);

// Periksa koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ambil data dari request
$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $data['username']; // Sesuaikan dengan nama input di form
    $email = $data['email'];
    $password = $data['password'];

    // Validasi apakah email sudah ada
    $checkEmail = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $result = $checkEmail->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["error" => "Email already exists."]);
    } else {
        // Enkripsi password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Masukkan data ke tabel
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Registration successful."]);
        } else {
            echo json_encode(["error" => "Failed to register."]);
        }
    }
} else {
    echo json_encode(["error" => "Invalid request method."]);
}

// Tutup koneksi
$conn->close();
?>
