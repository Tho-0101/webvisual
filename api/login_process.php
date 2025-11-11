<?php
// api/login_process.php
require '_api_header.php'; 
require 'db.php'; 

session_start(); 

$response = ['success' => false, 'message' => 'Lỗi không xác định'];
$postData = json_decode(file_get_contents('php://input'), true);

if ($postData && isset($postData['username']) && isset($postData['password'])) {
    
    $username = $conn->real_escape_string($postData['username']);
    $password = $postData['password'];

    $stmt = $conn->prepare("SELECT * FROM taikhoan WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // === BẮT ĐẦU CODE DEBUG ===
        // Đoạn code này sẽ BỎ QUA việc kiểm tra mật khẩu
        // và đăng nhập thẳng nếu username là 'admin'
        
        if ($user['username'] === 'admin') {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            
            $response['success'] = true;
            $response['message'] = 'Đăng nhập thành công (DEBUG)';
            $response['role'] = $user['role'];
        } else {
            // (Code kiểm tra mật khẩu bình thường cho user khác)
             if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                $response['success'] = true;
                $response['message'] = 'Đăng nhập thành công';
                $response['role'] = $user['role'];
             } else {
                 $response['message'] = 'Sai mật khẩu';
             }
        }
        // === KẾT THÚC CODE DEBUG ===

    } else {
        // Nếu không tìm thấy user, báo lỗi này
        $response['message'] = 'Lỗi: Không tìm thấy tên đăng nhập này (num_rows = 0)';
    }
    $stmt->close();
} else {
    $response['message'] = 'Dữ liệu không hợp lệ';
}

echo json_encode($response);
$conn->close();
?>