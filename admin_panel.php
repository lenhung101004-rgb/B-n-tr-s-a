<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Quản lý sản phẩm</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Admin Panel - Quản lý sản phẩm</h1>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Chức năng</th>
            <th>Thao tác</th>
        </tr>
        <tr>
            <td>Danh sách sản phẩm</td>
            <td><a href="admin_products.php">Xem tất cả sản phẩm</a></td>
        </tr>
        <tr>
            <td>Thêm sản phẩm mới</td>
            <td><a href="admin_product_add.php">Thêm sản phẩm</a></td>
        </tr>
    </table>
    
    <br>
    <a href="../index.php">← Quay lại trang chủ</a>
</body>
</html>
