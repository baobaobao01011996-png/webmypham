<?php
  session_start();

  require_once('../../utils/utility.php');
  require_once('../../Database/dbhelper.php');
  require_once('process_form_register.php');

  $user = getUserToken();
  if($user != null){
    header('Location: ../');
    die();
  }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng ký</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
    }
    .login-card {
      background: white;
      border-radius: 1rem;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      max-width: 420px;
    }
    .social-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.2rem;
      transition: all 0.3s;
    }
    .social-btn.github { background: #333; }
    .social-btn.google { background: #ea4335; }
    .social-btn.facebook { background: #3b5998; }
    .social-btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }

    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      color: #888;
      margin: 1.5rem 0;
    }
    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #ddd;
    }
    .divider span { padding: 0 1rem; }

    .toggle-link {
      cursor: pointer;
      color: #667eea;
      font-weight: 600;
    }
    .toggle-link:hover { text-decoration: underline; }

  
    .input-group-text {
      background: #fff;
      border: 1px solid #ced4da;
      border-right: none;
      border-radius: 0.5rem 0 0 0.5rem;
    }
    .form-control {
      border-left: none;
      border-radius: 0 0.5rem 0.5rem 0;
    }
    .input-group:focus-within {
      box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
    }
    .input-group:focus-within .input-group-text,
    .input-group:focus-within .form-control {
      border-color: #667eea;
      box-shadow: none; 
      border-radius: 2px;
    }
    .input-group:focus-within .input-group-text {
      border-right: none;
    }
    .input-group:focus-within .form-control {
      border-left: none;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-11 col-md-8 col-lg-5">
      <div class="login-card">
        <!-- Form Đăng ký -->
        <div class="p-5">
          <h3 class="text-center mb-4 fw-bold">Đăng ký</h3>
          <form method = "post" onsubmit="return validateForm();">
            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                <input type="text" class="form-control form-control-lg" placeholder="Họ và tên" name = "fullname" value="<?=$fullname?>" required>
              </div>
            </div>
            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                <input type="email" class="form-control form-control-lg" placeholder="Email" name = "email" value="<?=$email?>" required>
              </div>
            </div>
            <div class="mb-3">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" class="form-control form-control-lg" placeholder="Mật khẩu" name = "password" id = "pwd" minlength= "6" required>
              </div>
            </div>
            <div class="mb-4">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" class="form-control form-control-lg" placeholder="Nhập lại mật khẩu" id = "confirmation_pwd" minlength= "6" required>
              </div>
            </div>

            <?php if(!empty($msg)): ?>
              <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Lỗi:</strong> <?=htmlspecialchars($msg)?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-success btn-lg w-100 mb-3">Tạo tài khoản</button>
          </form>
          <div class="text-center">
            <span>Đã có tài khoản? </span>
            <a href="login.php" class="text-decoration-none text-primary fw-bold">Đăng nhập ngay</a>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
<!--
<script>
  function toggleForm() {
    document.getElementById('loginBox').classList.toggle('d-none');
    document.getElementById('registerBox').classList.toggle('d-none');
  }
</script>-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function validateForm() {
    let pwd = document.getElementById('pwd');
    let confirmPwd = document.getElementById('confirmation_pwd');
    let error = document.getElementById('password-error');

    if (error) error.remove();

    if (pwd.value !== confirmPwd.value) {

      let div = document.createElement('div');
      div.id = 'password-error';
      div.className = 'text-danger small mt-1';
      div.innerHTML = 'Mật khẩu nhập lại không khớp!';
      
      confirmPwd.parentElement.parentElement.appendChild(div);
      confirmPwd.focus();
      return false;
    }
    return true;
  }
</script>

</body>
</html>