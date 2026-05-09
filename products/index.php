<?php
session_start();
// Vẫn cần db.php nếu phần đăng nhập dùng MySQL
include("../../config/db.php");

if (!isset($_SESSION["user"])) {
    header("Location: ../../auth/login.php");
    exit();
}

// Lấy dữ liệu từ dự án Next.js của bạn
$url = "http://localhost:3000/products.json";
$json_data = @file_get_contents($url); 
$products = json_decode($json_data, true);

if (!$products) {
    $products = []; 
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Danh sách Sản phẩm</title>
</head>
<body>
    <h2>Quản lý Sản phẩm (Dữ liệu tĩnh)</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Tên sản phẩm</th>
            <th>Giá</th>
            <th>Ảnh</th>
        </tr>
        <?php foreach ($products as $item) { ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= $item['name'] ?></td>
                <td><?= number_format($item['price']) ?> VNĐ</td>
                <td><img src="http://localhost:3000<?= $item['image'] ?>" width="50"></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>