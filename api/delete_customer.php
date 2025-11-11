<?php
// api/delete_customer.php
require '_api_header.php';
require 'db.php'; 

$response = ['success' => false, 'message' => 'Lỗi'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // --- Logic quan trọng: Không cho xóa "Khách lẻ" (ID = 1) ---
    if ($id == 1) {
        $response['message'] = 'Không thể xóa khách hàng "Khách lẻ"!';
        echo json_encode($response);
        $conn->close();
        exit;
    }
    // --- Kết thúc logic ---

    $sql = "DELETE FROM khachhang WHERE makh = $id";

    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Đã xóa khách hàng thành công';
    } else {
        $response['message'] = 'Lỗi CSDL: ' . $conn->error;
    }
} else {
    $response['message'] = 'ID khách hàng không hợp lệ';
}

echo json_encode($response);
$conn->close();
?>