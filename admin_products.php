<?php
session_start();

// Xử lý xóa sản phẩm
if (isset($_GET['delete'])) {
    $item_id = intval($_GET['delete']);
    $sql = "DELETE FROM product WHERE item_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    header("Location: admin_products.php");
    exit();
}
$conn = mysqli_connect("localhost","root","","BTL1");
// Lấy danh sách sản phẩm
$sql = "SELECT p.*, c.cate_name FROM product p 
        INNER JOIN category c ON p.cate_id = c.cate_id 
        ORDER BY p.item_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sản phẩm</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Danh sách sản phẩm</h1>
    
    <a href="admin_panel.php">← Quay lại Admin Panel</a> | 
    <a href="admin_product_add.php">+ Thêm sản phẩm mới</a>
    
    <br><br>
    
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Ngày tạo</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['item_id']; ?></td>
                    <td><img src="../<?php echo htmlspecialchars($row['item_image']); ?>" width="60" height="60"></td>
                    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['cate_name']); ?></td>
                    <td><?php echo number_format($row['item_price']); ?> đ</td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <a href="admin_product_edit.php?id=<?php echo $row['item_id']; ?>">Sửa</a> |
                        <a href="admin_products.php?delete=<?php echo $row['item_id']; ?>" 
                           onclick="return confirm('Xác nhận xóa sản phẩm này?')">Xóa</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Chưa có sản phẩm nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <br>
    <p>Tổng số sản phẩm: <?php echo mysqli_num_rows($result); ?></p>
</body>
</html>
