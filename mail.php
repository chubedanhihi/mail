<?php
require "PHPMailer-master/src/PHPMailer.php";
require "PHPMailer-master/src/SMTP.php";
require "PHPMailer-master/src/Exception.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $tieude = $_POST['tieude'];
    $content = $_POST['content'];

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        // Cấu hình server
        $mail->isSMTP();
        $mail->CharSet = "utf-8";
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        
        // Thông tin người gửi
        $nguoigui = 'tiennamx15@gmail.com';
        $matkhau = 'iyseseyetwpczgac'; // mật khẩu ứng dụng (không phải mật khẩu gmail)
        $tennguoigui = 'NGUYEN DINH TIEN';

        $mail->Username = $nguoigui;
        $mail->Password = $matkhau;
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Gửi từ ai
        $mail->setFrom($nguoigui, $tennguoigui);

        // Gửi đến ai (từ form)
        $mail->addAddress($email);

        // Tiêu đề và nội dung
        $mail->isHTML(true);
        $mail->Subject = $tieude;
        $mail->Body = nl2br($content);

        // Đính kèm file (nếu có)
        if (!empty($_FILES['file']['tmp_name'])) {
            $mail->addAttachment($_FILES['file']['tmp_name'], $_FILES['file']['name']);
        }

        // Bỏ kiểm tra SSL cứng
        $mail->smtpConnect([
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true
            ]
        ]);

        $mail->send();
        echo '<h3 style="color:green;">✅ Đã gửi mail thành công!</h3>';

    } catch (Exception $e) {
        echo '<h3 style="color:red;">❌ Mail không gửi được. Lỗi: ' . $mail->ErrorInfo . '</h3>';
    }
}
?>