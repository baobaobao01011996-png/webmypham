<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();}

$fullname = $email = $msg = '';

if(!empty($_POST)){
    $email = getPost('email');
    $password = getPost('password');
    $password = getSecurityMD5($password);

    $sql = "select * from user where email = '$email' and password = '$password'";
    $userExits = executeResult($sql, true);

    if($userExits == null){
        $msg = 'Đăng nhập không thành công, vui lòng kiểm tra lại email hoặc mật khẩu!!!';
    } else {
        //login thành công
        $token = getSecurityMD5($userExits['email'].time());
        setcookie('token', $token, time() + 7 * 24 * 60 * 60, '/');
        $created_at = date('Y-m-d H:i:s');


        $_SESSION['user'] = $userExits;

        $userId = $userExits['id'];
        $sql = "insert into tokens (user_id, token, created_at)
                values ('$userId', '$token', '$created_at')";
        execute($sql);

        header('Location: ../');
        die();
    }
}
?>


