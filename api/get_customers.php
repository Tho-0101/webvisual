<?php
// api/get_customers.php
require '_api_header.php';
require 'db.php';

$response = ['success' => false, 'data' => []];
$sql = "SELECT makh, hoten, sdt, diachi FROM khachhang ORDER BY hoten ASC";
$result = $conn->query($sql);
$data = [];
while($row = $result->fetch_assoc()) {
    $data[] = $row;
}
$response['success'] = true;
$response['data'] = $data;
echo json_encode($response);
$conn->close();
?>