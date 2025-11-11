<?php
// api/save_customer.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'message' => 'Lỗi'];
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData) {
    $makh = $postData['makh'];
    $hoten = $conn->real_escape_string($postData['hoten']);
    $sdt = $conn->real_escape_string($postData['sdt']);
    $diachi = $conn->real_escape_string($postData['diachi']);

    if (empty($makh)) { 
        $sql = "INSERT INTO khachhang (hoten, sdt, diachi) VALUES ('$hoten', '$sdt', '$diachi')";
    } else { 
        $sql = "UPDATE khachhang SET hoten='$hoten', sdt='$sdt', diachi='$diachi' 
                WHERE makh=" . (int)$makh;
    }

    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Lưu khách hàng thành công';
    } else {
        $response['message'] = 'Lỗi CSDL: ' . $conn->error;
    }
}
echo json_encode($response);
$conn->close();
?>