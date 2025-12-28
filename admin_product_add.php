<?php
session_start();

// Lấy danh sách danh mục
$conn = mysqli_connect("localhost","root","","btl1");
$sql = "SELECT * FROM category ORDER BY cate_name";
$categories = mysqli_query($conn, $sql);

// Xử lý thêm sản phẩm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $cate_id = intval($_POST['cate_id']);
    $item_price = intval($_POST['item_price']);
    $item_image = trim($_POST['item_image']);
    
    if (!empty($item_name) && !empty($item_image) && $item_price > 0) {
        $sql = "INSERT INTO product (cate_id, item_name, item_price, item_image) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isis", $cate_id, $item_name, $item_price, $item_image);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_products.php");
            exit();
        } else {
            $error = "Lỗi khi thêm sản phẩm!";
        }
    } else {
        $error = "Vui lòng điền đầy đủ thông tin!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Thêm sản phẩm mới</h1>
    
    <a href="admin_products.php">← Quay lại danh sách</a>
    
    <br><br>
    
    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <table border="0" cellpadding="5">
            <tr>
                <td>Tên sản phẩm:</td>
                <td><input type="text" name="item_name" required style="width:400px; padding:8px;"></td>
            </tr>
            <tr>
                <td>Danh mục:</td>
                <td>
                    <select name="cate_id" required style="width:416px; padding:8px;">
                        <option value="">-- Chọn danh mục --</option>
                        <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?php echo $cat['cate_id']; ?>">
                            <?php echo htmlspecialchars($cat['cate_name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Giá (VNĐ):</td>
                <td><input type="number" name="item_price" required min="0" style="width:400px; padding:8px;"></td>
            </tr>
            <tr>
                <td>Đường dẫn hình ảnh:</td>
                <td>
                    <input type="text" name="item_image" required placeholder="img/product/ten_file.jpg" style="width:400px; padding:8px;">
                    <br><small>Ví dụ: img/product/tea_01.jpg</small>
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" style="padding:10px 30px; cursor:pointer;">Thêm sản phẩm</button>
                    <button type="reset" style="padding:10px 30px; cursor:pointer;">Làm mới</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
