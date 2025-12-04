<?php

$fullname = $email = $msg = '';

if(!empty($_POST)){
    $fullname = getPost('fullname');
    $email = getPost('email');
    $password = getPost('password');

    //validate
    if(empty($fullname) || empty($email) || empty($password) || strlen($password) < 6){    
    }else{
        //validate thanh cong
        $userExits = executeResult("select * from user where email =
            '$email'", true);
        if($userExits != null){
            $msg ='Email đã được sử dụng';
        }
        else{
            $create_at = $update_at = date('Y-m-d H:i:s');
            //mahoamd5
            $password = getSecurityMD5($password);

            $sql = "insert into user (fullname, email, password,
                role_id, create_at, update_at, deleted) values('$fullname', '$email', '$password',
                2, '$create_at', '$update_at', 0)";
            
            execute($sql);
            header('Location: login.php');
            die();
        }
    }
}

?>

