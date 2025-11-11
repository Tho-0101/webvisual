<?php
// api/create_order.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'message' => 'Lỗi'];
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData && !empty($postData['items'])) {
    
    $manv = (int)$postData['manv'];
    $makh = 1; // Giả định 1 là "Khách lẻ"
    $giamgia = (float)$postData['giamgia'];
    $items = $postData['items'];
    $trangthai = 'Hoàn thành'; // Đơn tại quầy = Hoàn thành ngay

    $conn->begin_transaction();

    try {
        // 1. INSERT vào `donhang` (phiên bản cho khách tại quầy)
        $sql_donhang = "INSERT INTO donhang (ngaytao, manv, makh, giamgia, trangthai) 
                        VALUES (NOW(), $manv, $makh, $giamgia, '$trangthai')";
        
        if (!$conn->query($sql_donhang)) {
            throw new Exception("Lỗi tạo đơn hàng: "."$conn->error");
        }
        $madh = $conn->insert_id; // Lấy mã đơn hàng mới

        // 2. INSERT vào `chitietdh`
        foreach ($items as $item) {
            $masp = (int)$item['masp'];
            $soluong = (int)$item['soluong'];
            $gia = (float)$item['gia']; 

            $sql_chitiet = "INSERT INTO chitietdh (madh, masp, soluong, gia) 
                            VALUES ($madh, $masp, $soluong, $gia)";
            
            if (!$conn->query($sql_chitiet)) {
                throw new Exception("Lỗi thêm chi tiết: "."$conn->error");
            }
        }

        $conn->commit();
        $response['success'] = true;
        $response['message'] = "Tạo đơn hàng #$madh thành công!";

    } catch (Exception $e) {
        $conn->rollback();
        $response['message'] = $e->getMessage();
    }

} else {
    $response['message'] = 'Không có sản phẩm trong đơn';
}

echo json_encode($response);
$conn->close();
?>