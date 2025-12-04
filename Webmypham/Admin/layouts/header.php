<!--?php
    session_start();

    require_once('../../utils/utility.php');
    require_once('../../Database/dbhelper.php');

    $user = getUserToken();
    if($user == null){
        header('Location: ../../authen/login.php');
        die();
    }
?>-->

<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin - Web Mỹ Phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    :root {
      --primary: #667eea;
      --primary-dark: #764ba2;
    }
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
    }
    /* =================== SIDEBAR =================== */
    .admin-sidebar {
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      width: 280px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      z-index: 1000;
      overflow-y: auto;
      box-shadow: 5px 0 15px rgba(0,0,0,0.1);
    }
    .sidebar-header {
      padding: 25px 20px;
      text-align: center;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    .sidebar-header h3 {
      margin: 0;
      font-weight: 700;
      font-size: 1.5rem;
    }
    .sidebar-header small {
      opacity: 0.8;
    }
    .nav-sidebar .nav-link {
      color: rgba(255,255,255,0.85);
      padding: 14px 25px;
      border-radius: 0;
      transition: all 0.3s;
      font-size: 15px;
    }
    .nav-sidebar .nav-link:hover,
    .nav-sidebar .nav-link.active {
      background: rgba(255,255,255,0.2);
      color: white;
      font-weight: 600;
      padding-left: 30px;
    }
    .nav-sidebar .nav-link i {
      width: 20px;
      text-align: center;
    }
    .nav-sidebar hr {
      border-color: rgba(255,255,255,0.1);
      margin: 15px 25px;
    }
    /* =================== MAIN CONTENT =================== */
    .admin-main {
      margin-left: 280px;
      min-height: 100vh;
      padding: 0;
    }
    .top-bar {
      background: white;
      padding: 20px 30px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 900;
    }
    @media (max-width: 992px) {
      .admin-sidebar { width: 80px; }
      .admin-sidebar .sidebar-header h3,
      .admin-sidebar .nav-link span { display: none; }
      .admin-sidebar .nav-link { padding: 15px; text-align: center; }
      .admin-sidebar .nav-link i { font-size: 1.4rem; }
      .admin-main { margin-left: 80px; }
    }
  </style>
</head>
<body>

<!-- ====================== SIDEBAR TRÁI ====================== -->
<div class="admin-sidebar">
  <div class="sidebar-header">
    <h3>Web Mỹ Phẩm</h3>
    <small>Admin Panel</small>
  </div>

  <nav class="nav-sidebar mt-3">
    <a href="" class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php' && !isset($_GET['page'])) ? 'active' : '' ?>">
      <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/category/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-tags"></i> <span>Quản lý danh mục</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/product/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-box"></i> <span>Quản lý sản phẩm</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/order/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-shopping-cart"></i> <span>Quản lý đơn hàng</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/feedback/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-comment-alt"></i> <span>Phản hồi khách</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/user/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-users"></i> <span>Quản lý người dùng</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/revenue/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-chart-line"></i> <span>Doanh thu</span>
    </a>
    <a href="" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], '/report/') !== false) ? 'active' : '' ?>">
      <i class="fas fa-file-alt"></i> <span>Báo cáo thống kê</span>
    </a>

    <hr>

    <a href="../authen/logout.php" class="nav-link text-danger">
      <i class="fas fa-sign-out-alt"></i> <span>Đăng xuất</span>
    </a>
  </nav>
</div>
<!-- ====================== HẾT SIDEBAR ====================== -->

<!-- ====================== NỘI DUNG BÊN PHẢI ====================== -->
<div class="admin-main">

  <!-- Top bar chào mừng -->
  <div class="top-bar">
    <h4 class="mb-0">
      Xin chào, <strong class="text-primary"><?=htmlspecialchars($user['fullname'] ?? 'Admin')?></strong>
    </h4>
    <div class="text-muted">
      <i class="far fa-calendar-alt me-1"></i> <?=date('d/m/Y')?>
      <span class="mx-2">|</span>
      <i class="far fa-clock me-1"></i> <?=date('H:i')?>
    </div>
  </div>

  <!-- NỘI DUNG CHÍNH SẼ ĐƯỢC ĐẶT TỪ ĐÂY TRỞ XUỐNG -->
  <div class="p-4">
    <!-- Anh chèn nội dung từng trang vào đây -->