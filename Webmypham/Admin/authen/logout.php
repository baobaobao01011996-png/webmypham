<?php
  require_once('../../utils/utility.php');
  require_once('../../Database/dbhelper.php');

  $token = getCookie('token');
  setcookie('token', '', time() - 100, '/');


  session_destroy();
?>