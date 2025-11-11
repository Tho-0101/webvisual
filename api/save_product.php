<?php
// api/save_product.php
require '_api_header.php';
require 'db.php'; 

$response = ['success' => false, 'message' => 'Lỗi'];
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData) {
    // Lấy dữ liệu từ form
    $masp = $postData['masp'];
    $tensp = $conn->real_escape_string($postData['tensp']);
    $giaban = (float)$postData['giaban'];
    $madm = !empty($postData['madm']) ? (int)$postData['madm'] : 'NULL'; 
    $madv = !empty($postData['madv']) ? (int)$postData['madv'] : 'NULL'; 
    
    // === DỮ LIỆU MỚI ===
    $hinhanh = $conn->real_escape_string($postData['hinhanh']);
    $mota = $conn->real_escape_string($postData['mota']);
    // === KẾT THÚC DỮ LIỆU MỚI ===

    if (empty($masp)) { 
        // === CẬP NHẬT LỆNH INSERT ===
        $sql = "INSERT INTO sanpham (tensp, giaban, madm, madv, hinhanh, mota) 
                VALUES ('$tensp', $giaban, $madm, $madv, '$hinhanh', '$mota')";
    } else { 
        // === CẬP NHẬT LỆNH UPDATE ===
        $sql = "UPDATE sanpham 
                SET tensp='$tensp', 
                    giaban=$giaban, 
                    madm=$madm, 
                    madv=$madv, 
                    hinhanh='$hinhanh', 
                    mota='$mota' 
                WHERE masp=" . (int)$masp;
    }
    
    if ($conn->query($sql) === TRUE) {
        $response['success'] = true;
        $response['message'] = 'Lưu sản phẩm thành công';
    } else {
        $response['message'] = 'Lỗi CSDL: ' . $conn->error;
    }
}
echo json_encode($response);
$conn->close();
?>