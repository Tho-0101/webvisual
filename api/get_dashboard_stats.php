<?php
// api/get_dashboard_stats.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

$sql_doanhthu = "SELECT SUM(ct.soluong * ct.gia) as total 
                 FROM donhang dh
                 JOIN chitietdh ct ON dh.madh = ct.madh
                 WHERE DATE(dh.ngaytao) = CURDATE()";
$doanhthu = $conn->query($sql_doanhthu)->fetch_assoc()['total'] ?: 0;

$sql_don = "SELECT COUNT(*) as total FROM donhang WHERE DATE(ngaytao) = CURDATE()";
$don = $conn->query($sql_don)->fetch_assoc()['total'] ?: 0;

$sql_sp = "SELECT COUNT(*) as total FROM sanpham";
$sp = $conn->query($sql_sp)->fetch_assoc()['total'] ?: 0;

$response['success'] = true;
$response['data'] = [
    'revenue_today' => (float)$doanhthu,
    'orders_today' => (int)$don,
    'total_products' => (int)$sp
];

echo json_encode($response);
$conn->close();
?>