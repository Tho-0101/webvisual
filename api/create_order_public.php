<?php
// api/create_order_public.php
require '_api_header.php';
require 'db.php'; 

$response = ['success' => false, 'message' => 'Lỗi'];
$postData = json_decode(file_get_contents('php://input'), true);

// Kiểm tra xem có thông tin giao hàng và sản phẩm không
if ($postData && !empty($postData['items']) && !empty($postData['shipping'])) {
    
    // 1. Lấy thông tin giao hàng từ form
    $shipping = $postData['shipping'];
    $ten_nguoinhan = $conn->real_escape_string($shipping['ten_nguoinhan']);
    $sdt_nguoinhan = $conn->real_escape_string($shipping['sdt_nguoinhan']);
    $diachi_giaohang = $conn->real_escape_string($shipping['diachi_giaohang']);
    $ghichu = $conn->real_escape_string($shipping['ghichu']);
    
    // 2. Lấy thông tin đơn hàng
    $items = $postData['items'];
    $makh = 1; // Gán cứng là "Khách lẻ" (ID=1)
    $trangthai = 'Mới'; // Đơn hàng online mới luôn là 'Mới'

    $conn->begin_transaction();

    try {
        // 3. Tạo đơn hàng (Bảng donhang)
        // Cần dùng prepared statements!
        $sql_donhang = "INSERT INTO donhang 
                            (ngaytao, makh, ten_nguoinhan, sdt_nguoinhan, diachi_giaohang, ghichu, trangthai) 
                        VALUES 
                            (NOW(), $makh, '$ten_nguoinhan', '$sdt_nguoinhan', '$diachi_giaohang', '$ghichu', '$trangthai')";
        
        if (!$conn->query($sql_donhang)) {
            throw new Exception("Lỗi khi tạo đơn hàng: " . $conn->error);
        }
        $madh = $conn->insert_id; // Lấy ID đơn hàng vừa tạo

        // 4. Thêm chi tiết đơn hàng (Bảng chitietdh)
        foreach ($items as $item) {
            $masp = (int)$item['masp'];
            $soluong = (int)$item['soluong'];
            $gia = (float)$item['gia']; 

            $sql_chitiet = "INSERT INTO chitietdh (madh, masp, soluong, gia) 
                            VALUES ($madh, $masp, $soluong, $gia)";
            
            if (!$conn->query($sql_chitiet)) {
                throw new Exception("Lỗi khi thêm chi tiết: " . $conn->error);
            }
        }

        // 5. Hoàn tất
        $conn->commit();
        $response['success'] = true;
        $response['message'] = "Đặt hàng thành công! Đơn hàng của bạn là #" . $madh;

    } catch (Exception $e) {
        $conn->rollback();
        $response['message'] = $e->getMessage();
    }

} else {
    $response['message'] = 'Dữ liệu không hợp lệ (thiếu sản phẩm hoặc thông tin giao hàng)';
}

echo json_encode($response);
$conn->close();
?>