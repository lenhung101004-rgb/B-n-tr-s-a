<?php
session_start();
require './database/connect.php';

// Lấy danh sách category
$sql_category = "SELECT * FROM category";
$result_category = mysqli_query($conn, $sql_category);

// Lấy 8 sản phẩm mới nhất để hiển thị dạng grid 4 cột
$sql_products = "SELECT p.*, c.cate_name FROM product p 
                 INNER JOIN category c ON p.cate_id = c.cate_id 
                 ORDER BY p.created_at DESC, p.item_id DESC
                 LIMIT 9";
$result_products = mysqli_query($conn, $sql_products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milk Tea Store - Trang chủ</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <nav>
            <h1><a href ='admin/admin_panel.php' style="text-decoration:none">🍵 Milk Tea Store</a></h1>
            <ul>
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="order_form.php">📝 Đặt hàng</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="banner">
            <h2>Chào mừng đến với Milk Tea Store!</h2>
            <p>Thưởng thức hương vị trà sữa tuyệt vời nhất</p>
            <a href="order_form.php">Đặt hàng ngay</a>
        </div>

        <h2>📂 Danh mục sản phẩm</h2>
        <table>
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Tên danh mục</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (mysqli_num_rows($result_category) > 0) {
                    while($row = mysqli_fetch_assoc($result_category)) {
                        echo "<tr>";
                        echo "<td><img src='" . htmlspecialchars($row['cate_img']) . "' alt='" . htmlspecialchars($row['cate_name']) . "' class='category-img'></td>";
                        echo "<td>" . htmlspecialchars($row['cate_name']) . "</td>";
                        echo "<td><a href='products.php?q=" . urlencode($row['cate_name']) . "' class='btn'>Xem sản phẩm</a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center'>Chưa có danh mục nào</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <h2>✨ Sản phẩm mới về</h2>
        
        <table style="border:none;">
            <tbody>
                <?php 
                if (mysqli_num_rows($result_products) > 0) {
                    $count = 0;
                    while($row = mysqli_fetch_assoc($result_products)) {
                        // Mở hàng mới sau mỗi 3 sản phẩm
                        if ($count % 3 == 0) {
                            if ($count > 0) echo "</tr>";
                            echo "<tr>";
                        }
                        
                        echo "<td style='width:33.33%; vertical-align:top; padding:10px;'>";
                        echo "  <table style='width:100%; border:1px solid #ddd; border-radius:8px;'>";
                        echo "    <tr>";
                        echo "      <td style='text-align:center; padding:15px; background-color:#f9f9f9; height:200px;'>";
                        echo "        <img src='" . htmlspecialchars($row['item_image']) . "' alt='" . htmlspecialchars($row['item_name']) . "' style='width:100%; height:100%; object-fit:contain;'>";
                        echo "      </td>";
                        echo "    </tr>";
                        echo "    <tr>";
                        echo "      <td style='text-align:center; padding:8px; height:70px; vertical-align:middle;'>";
                        echo "        <span style='font-size:16px; color:#333;'>" . htmlspecialchars($row['item_name']) . "</span>";
                        echo "      </td>";
                        echo "    </tr>";
                        echo "    <tr>";
                        echo "      <td style='text-align:center; padding:10px;'>";
                        echo "        <span class='price' style='font-size:18px; font-weight:bold; color:#4CAF50;'>" . number_format($row['item_price']) . " đ</span>";
                        echo "      </td>";
                        echo "    </tr>";
                        echo "  </table>";
                        echo "</td>";
                        
                        $count++;
                    }
                    
                            // Đóng hàng cuối cùng
            echo "</tr>";

        } else {
            echo "<tr><td style='text-align:center;'>Chưa có sản phẩm nào</td></tr>";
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
