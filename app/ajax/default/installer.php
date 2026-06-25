<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'thanhdieu-installer-v2') {
    usleep(500000);
    date_default_timezone_set("Asia/Ho_Chi_Minh");
    
    $dbServer = trim($_POST['__ThanhDieuDbServer']);
    $dbName = trim($_POST['__ThanhDieuDbName']);
    $dbUser = trim($_POST['__ThanhDieuDbUser']);
    $dbPwd = trim($_POST['__ThanhDieuDbPwd']);
    $hovaten = trim($_POST['hovaten']);
    $taikhoan = trim($_POST['taikhoan']);
    $matkhau = password_hash($_POST['matkhau'], PASSWORD_BCRYPT, ['cost' => 7]);
    $quyenhan = $_POST['quyenhan'];

    $response = ['success' => false, 'message' => ''];

    try {
        $conn = new mysqli($dbServer, $dbUser, $dbPwd);
        if ($conn->connect_error) {
            throw new Exception('Kết nối thất bại: ' . $conn->connect_error);
        }

        if ($conn->select_db($dbName) === FALSE) {
            throw new Exception('Không thể chọn cơ sở dữ liệu: ' . $conn->error);
        }

        $sqlFile = $_SERVER['DOCUMENT_ROOT'] . '/install/wusteamv3.sql';

        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            if ($sql === false) {
                throw new Exception('Không thể đọc nội dung của tệp SQL.');
            }

            $multi_query_result = $conn->multi_query($sql);
            if (!$multi_query_result) {
                throw new Exception('Lỗi nhập dữ liệu SQL: ' . $conn->error);
            }
            do {
                if ($result = $conn->store_result()) {
                    $result->free();
                }
            } while ($conn->next_result());

            $dbConfigContent = '<?php' . PHP_EOL . '$localhost_db = \'' . $dbServer . '\';' . PHP_EOL . '$username_db = \'' . $dbUser . '\';' . PHP_EOL . '$password_db = \'' . $dbPwd . '\';' . PHP_EOL . '$database_db = \'' . $dbName . '\';' . PHP_EOL . '';
            $dbConfigFile = $_SERVER['DOCUMENT_ROOT'] . '/app/function/db.sql.php';
            if (file_put_contents($dbConfigFile, $dbConfigContent) === false) {
                throw new Exception('Không thể tạo tệp db.sql.php.');
            }
            
            $stmt = $conn->prepare("INSERT INTO users (hovaten, username, password, rank) VALUES (?, ?, ?, ?)");
            if (!$stmt) {
                throw new Exception('Lỗi câu lệnh SQL: ' . $conn->error);
            }
            $stmt->bind_param("ssss", $hovaten, $taikhoan, $matkhau, $quyenhan);
            if (!$stmt->execute()) {
                throw new Exception('Lỗi khi thêm người dùng: ' . $stmt->error);
            }
            $stmt->close();

            $currentTime = date("Y-m-d H:i:s");
            $stmtUpdateSettings = $conn->prepare("UPDATE ws_settings SET `deploy-date`= ?");
            if (!$stmtUpdateSettings) {
                throw new Exception('Lỗi khi chuẩn bị câu lệnh SQL: ' . $conn->error);
            }
            $stmtUpdateSettings->bind_param("s", $currentTime);
            if (!$stmtUpdateSettings->execute()) {
                throw new Exception('Lỗi khi cập nhật thời gian: ' . $stmtUpdateSettings->error);
            }
            $stmtUpdateSettings->close();
            
            if (!unlink($sqlFile)) {
                throw new Exception('Không thể xóa tệp wusteamv3.sql.');
            }
            
            if (file_put_contents($_SERVER['DOCUMENT_ROOT'] . '/install.lock', 'thanhdieu') === false) {
                throw new Exception('Không thể tạo file install.lock.');
            }
            
            $_SESSION['taikhoan'] = $taikhoan;
            $_SESSION['admin'] = $taikhoan;
            
            $response['success'] = true;
            $response['message'] = '<b>Cài đặt CDSL Hoàn Tất!</b><br>Tài Khoản: '.$taikhoan.'<br>Mật Khẩu: '.trim($_POST['matkhau']).'';
        } else {
            throw new Exception('Tệp SQL không tồn tại.');
        }

        $conn->close();
    } catch (Exception $e) {
        // $response['message'] = 'Thông tin kết nối không chính xác, vui lòng quay lại bước cấu hình CSDL.';
        $response['message'] = $e->getMessage();
    }

    echo json_encode($response);
    exit;
}
