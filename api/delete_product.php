<?php
// api/delete_product.php
require '_api_header.php';
require 'db.php'; 

$response = ['success' => false, 'message' => 'Lỗi'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM sanpham WHERE masp = $id";

    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Đã xóa sản phẩm thành công';
    } else {
        // Lỗi 1451: Lỗi khóa ngoại (sản phẩm đã có trong đơn hàng)
        if ($conn->errno == 1451) { 
            $response['message'] = 'Không thể xóa! Sản phẩm này đã tồn tại trong một đơn hàng.';
        } else {
            $response['message'] = 'Lỗi CSDL: ' . $conn->error;
        }
    }
} else {
    $response['message'] = 'ID sản phẩm không hợp lệ';
}

echo json_encode($response);
$conn->close();
?>