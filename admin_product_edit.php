<?php
session_start();

$item_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Lấy danh sách danh mục
$conn = mysqli_connect("localhost","root","","btl1");
$sql = "SELECT * FROM category ORDER BY cate_name";
$categories = mysqli_query($conn, $sql);

// Lấy thông tin sản phẩm
$sql = "SELECT * FROM product WHERE item_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$product = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$product) {
    die("Không tìm thấy sản phẩm! <a href='admin_products.php'>Quay lại</a>");
}

// Xử lý cập nhật
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $cate_id = intval($_POST['cate_id']);
    $item_price = intval($_POST['item_price']);
    $item_image = trim($_POST['item_image']);
    
    if (!empty($item_name) && !empty($item_image) && $item_price > 0) {
        $sql = "UPDATE product SET cate_id = ?, item_name = ?, item_price = ?, item_image = ? WHERE item_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "isisi", $cate_id, $item_name, $item_price, $item_image, $item_id);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: admin_products.php");
            exit();
        } else {
            $error = "Lỗi khi cập nhật sản phẩm!";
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
    <title>Sửa sản phẩm</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Sửa sản phẩm #<?php echo $item_id; ?></h1>
    
    <a href="admin_products.php">← Quay lại danh sách</a>
    
    <br><br>
    
    <?php if (isset($error)): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <table border="0" cellpadding="5">
            <tr>
                <td>Tên sản phẩm:</td>
                <td><input type="text" name="item_name" value="<?php echo htmlspecialchars($product['item_name']); ?>" required style="width:400px; padding:8px;"></td>
            </tr>
            <tr>
                <td>Danh mục:</td>
                <td>
                    <select name="cate_id" required style="width:416px; padding:8px;">
                        <?php 
                        mysqli_data_seek($categories, 0); // Reset pointer
                        while ($cat = mysqli_fetch_assoc($categories)): 
                        ?>
                        <option value="<?php echo $cat['cate_id']; ?>" <?php echo ($cat['cate_id'] == $product['cate_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['cate_name']); ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Giá (VNĐ):</td>
                <td><input type="number" name="item_price" value="<?php echo $product['item_price']; ?>" required min="0" style="width:400px; padding:8px;"></td>
            </tr>
            <tr>
                <td>Đường dẫn hình ảnh:</td>
                <td>
                    <input type="text" name="item_image" value="<?php echo htmlspecialchars($product['item_image']); ?>" required style="width:400px; padding:8px;">
                    <br><small>Ví dụ: img/product/tea_01.jpg</small>
                </td>
            </tr>
            <tr>
                <td>Hình ảnh hiện tại:</td>
                <td>
                    <img src="../<?php echo htmlspecialchars($product['item_image']); ?>" width="100" height="100">
                </td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" style="padding:10px 30px; cursor:pointer;">Cập nhật</button>
                    <button type="reset" style="padding:10px 30px; cursor:pointer;">Hủy thay đổi</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
