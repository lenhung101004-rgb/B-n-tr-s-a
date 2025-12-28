<?php
session_start();
require './database/connect.php';

// Lấy tên category từ URL
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// Lấy danh sách sản phẩm theo category name
if (!empty($q)) {
    $search_term = "%$q%";
    $sql_products = "SELECT p.*, c.cate_name FROM product p 
                     INNER JOIN category c ON p.cate_id = c.cate_id 
                     WHERE c.cate_name LIKE ?
                     ORDER BY p.item_id DESC";
    $stmt = mysqli_prepare($conn, $sql_products);
    mysqli_stmt_bind_param($stmt, "s", $search_term);
    mysqli_stmt_execute($stmt);
    $result_products = mysqli_stmt_get_result($stmt);
} else {
    // Nếu không có q, hiển thị tất cả
    $sql_products = "SELECT p.*, c.cate_name FROM product p 
                     INNER JOIN category c ON p.cate_id = c.cate_id 
                     ORDER BY p.item_id DESC";
    $result_products = mysqli_query($conn, $sql_products);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $q ? 'Sản phẩm: ' . htmlspecialchars($q) : 'Tất cả sản phẩm'; ?> - Milk Tea Store</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <h1><a href="index.php" style="text-decoration:none">🍵 Milk Tea Store</a></h1>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="order_form.php">📝 Đặt hàng</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <a href="index.php">← Quay lại trang chủ</a>
        
        <h2>🔥 <?php echo $q ? 'Sản phẩm: ' . htmlspecialchars($q) : 'Tất cả sản phẩm'; ?></h2>
        
        <table>
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result_products) > 0) {
                    while($row = mysqli_fetch_assoc($result_products)) {
                        echo "<tr>";
                        echo "<td><img src='" . htmlspecialchars($row['item_image']) . "' alt='" . htmlspecialchars($row['item_name']) . "' class='product-img'></td>";
                        echo "<td>" . htmlspecialchars($row['item_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['cate_name']) . "</td>";
                        echo "<td><span class='price'>" . number_format($row['item_price']) . " đ</span></td>";
                        echo "<td>";
                        echo "<a href='order_form.php' class='btn btn-success'>Đặt hàng</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center'>Không tìm thấy sản phẩm</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <footer>
        <p>&copy; 2025 Milk Tea Store. All rights reserved.</p>
        <p>Địa chỉ: 18 Phố Viên - Phường Đức Thắng - Hà Nội | Điện thoại: 086-87-88-599</p>
    </footer>
</body>
</html>
