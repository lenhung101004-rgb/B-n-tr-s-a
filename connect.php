<?php
// Kết nối database với error handling tốt hơn
$servername = "localhost";
$username = "root";
$password = "";
$db = 'btl1';

// Tạo kết nối
$conn = mysqli_connect($servername, $username, $password, $db);

// Kiểm tra kết nối
if(mysqli_connect_errno()){
		echo"Không thể kết nối đến CSDL:".mysqli_connect_errno($con);
	}else{
		//echo "Kết nối thành công";
	}

// Set charset để hỗ trợ tiếng Việt
mysqli_set_charset($conn, "utf8mb4");

// Hàm helper để thực hiện prepared statement an toàn
function executeQuery($conn, $sql, $params = [], $types = "") {
    $stmt = mysqli_prepare($conn, $sql);
    
    if (!$stmt) {
        return false;
    }
    
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    return $stmt;
}

// Hàm helper để lấy kết quả từ prepared statement
function getResults($stmt) {
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    
    return $rows;
}
?>
