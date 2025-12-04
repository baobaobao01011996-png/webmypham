<?php
function fixSqlInjection($sql) {
    $sql = str_replace("'", "\\'", $sql);
    $sql = str_replace('"', '\\"', $sql);
    return $sql;
}

function getGet($key) {
    $value = '';
    if (isset($_GET[$key])) {
        $value = $_GET[$key];
        $value = fixSqlInjection($value);
    }
    return trim($value);
}

function getPost($key) {
    $value = '';
    if (isset($_POST[$key])) {
        $value = $_POST[$key];
        $value = fixSqlInjection($value);
    }
    return trim($value);
}

function getRequest($key) {
    $value = '';
    if (isset($_REQUEST[$key])) {
        $value = $_REQUEST[$key];
        $value = fixSqlInjection($value);
    }
    return trim($value);
}

function getCookie($key) {
    $value = '';
    if (isset($_COOKIE[$key])) {
        $value = $_COOKIE[$key];
        $value = fixSqlInjection($value);
    }
    return trim($value);
}

function getSecurityMD5($password){
    return md5(md5($password).PRIVATE_KEY);
}

/*
function getUserToken(){
    if($_SESSION['user']){
        return $_SESSION['user'];
    }
    $token = getCookie('token');
    $sql = "select * from tokens where token = '$token'";
    $item = executeResult($sql, true);
    if($item != null){
        $userId = $item['user_id'];
        $sql = "select * from user where id = '$userId'";
        $item = executeResult($sql, true);
        if($item != null){
            $_SESSION['user'] = $item;
            return $item;
        }
    }
    return null;
}*/

function getUserToken(){
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    // 1. Check session
    if(isset($_SESSION['user_id'])){
        return getUserById($_SESSION['user_id']);
    }
    // 2. Check cookie
    $token = getCookie('token');
    if(!$token){
        return null;
    }
    $sql = "SELECT * FROM tokens WHERE token = '$token'";
    $tokenItem = executeResult($sql, true);

    if($tokenItem != null){
        $userId = $tokenItem['user_id'];
        $user = getUserById($userId);
        if($user != null){
            $_SESSION['user_id'] = $userId;
            return $user;
        }
    }
    return null;
}
function getUserById($id){
    $sql = "SELECT * FROM user WHERE id = '$id'";
    return executeResult($sql, true);
}


?>
