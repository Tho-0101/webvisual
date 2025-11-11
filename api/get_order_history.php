<?php
// api/get_order_history.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

// Câu SQL tính tổng tiền
$sql = "SELECT 
            dh.madh, 
            dh.ngaytao, 
            nv.hoten AS ten_nhanvien, 
            kh.hoten AS ten_khachhang,
            dh.ten_nguoinhan,
            dh.trangthai,
            (SUM(IFNULL(ct.soluong, 0) * IFNULL(ct.gia, 0)) - IFNULL(dh.giamgia, 0)) AS tongtien
        FROM donhang AS dh
        LEFT JOIN nhanvien AS nv ON dh.manv = nv.manv
        LEFT JOIN khachhang AS kh ON dh.makh = kh.makh
        LEFT JOIN chitietdh AS ct ON dh.madh = ct.madh
        GROUP BY dh.madh
        ORDER BY dh.ngaytao DESC
        LIMIT 50";

$result = $conn->query($sql);
$data = [];
while($row = $result->fetch_assoc()) {
    $row['tongtien'] = (float)$row['tongtien'];
    $data[] = $row;
}

$response['success'] = true;
$response['data'] = $data;

echo json_encode($response);
$conn->close();
?>