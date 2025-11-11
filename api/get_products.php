<?php
// api/get_products.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];

$search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';

// === SỬA CÂU SQL NÀY ===
$sql = "SELECT sp.masp, sp.tensp, sp.giaban, sp.hinhanh, sp.mota, dm.tendm 
        FROM sanpham AS sp
        LEFT JOIN danhmuc AS dm ON sp.madm = dm.madm
        WHERE sp.tensp LIKE '%$search%'
        ORDER BY sp.tensp ASC";
// === KẾT THÚC SỬA ===

$result = $conn->query($sql);
$data = [];
while($row = $result->fetch_assoc()) {
    $row['giaban'] = (float)$row['giaban'];
    $data[] = $row;
}

$response['success'] = true;
$response['data'] = $data;

echo json_encode($response);
$conn->close();
?>