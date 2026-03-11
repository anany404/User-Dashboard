<?php
// auth guard
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$_currentUser = $_SESSION['user_name'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Xclusive IT-Info</title>
  <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css" />
  <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css" />
  <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css" />
  <link rel="stylesheet" href="assets/vendors/font-awesome/css/font-awesome.min.css" />
  <link rel="stylesheet" href="assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css" />
  <link rel="stylesheet" href="assets/css/style.css" />
  <link rel="shortcut icon" href="assets/images/mini-img.png" />
  <style>
    /* ══ Global responsive fixes (all pages) ══ */

    /* Sidebar hidden on tablet/mobile — shown via JS toggle */
    @media (max-width: 991px) {
      .sidebar {
        position: fixed !important;
        z-index: 1050;
        height: 100vh;
        left: -260px;
        transition: left 0.25s ease;
        overflow-y: auto;
      }
      .sidebar.active {
        left: 0 !important;
      }
      /* Overlay behind open sidebar */
      .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        z-index: 1040;
      }
      .sidebar-overlay.active { display: block; }

      .page-body-wrapper {
        margin-left: 0 !important;
        width: 100% !important;
        padding-left: 0 !important;
      }
      .navbar {
        left: 0 !important;
        width: 100% !important;
      }
    }

    @media (max-width: 767px) {
      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      .page-header .d-flex { flex-wrap: wrap; gap: 8px; }
      .content-wrapper { padding: 16px 12px !important; }
    }

    @media (max-width: 575px) {
      .navbar .profile-name { display: none; }
      .content-wrapper { padding: 12px 8px !important; }
    }

    /* Stat cards (dashboard) */
    .stat-card { border-radius: 10px; padding: 20px 16px; color: #fff; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 10px rgba(0,0,0,.12); transition: transform .2s; }
    .stat-card:hover { transform: translateY(-2px); }
    .stat-card .stat-icon { font-size: 2rem; opacity: .85; }
    .stat-card .stat-info h4 { margin: 0; font-size: 1.6rem; font-weight: 700; line-height: 1; }
    .stat-card .stat-info p  { margin: 4px 0 0; font-size: .85rem; opacity: .9; }
    .bg-grad-blue   { background: linear-gradient(135deg,#667eea,#764ba2); }
    .bg-grad-green  { background: linear-gradient(135deg,#43cea2,#185a9d); }
    .bg-grad-orange { background: linear-gradient(135deg,#f7971e,#ffd200); color:#333 !important; }
    .bg-grad-red    { background: linear-gradient(135deg,#f953c6,#b91d73); }

    /* User table styles */
    .user-table-card { border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.07); background:#fff; }
    .section-header { padding: 16px 20px 12px; border-bottom: 1px solid #f0f0f0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; }
    .section-header h5 { margin:0; font-weight:600; font-size:1rem; }
    .avatar-badge { width:34px; height:34px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-weight:700; font-size:13px; color:#fff; flex-shrink:0; }
    .role-badge { font-size:11px; padding:3px 10px; border-radius:20px; font-weight:600; text-transform:capitalize; }
    .role-admin    { background:#ffe0e6; color:#b91d73; }
    .role-employee { background:#e0f0ff; color:#185a9d; }
    .role-user     { background:#e6ffe0; color:#185a9d; }
  </style>
</head>
<body>

<!-- Overlay for mobile sidebar -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="container-scroller">

  <!-- ══ SIDEBAR ══ -->
  <nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="text-center sidebar-brand-wrapper d-flex align-items-center">
      <a class="sidebar-brand brand-logo" href="index.php"><img src="assets/images/logo.png" alt="logo" /></a>
      <a class="sidebar-brand brand-logo-mini pl-4 pt-3" href="index.php"><img src="assets/images/logo-mini.svg" alt="logo" /></a>
    </div>
    <ul class="nav">
      <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
          <div class="nav-profile-image">
            <img src="assets/images/faces/face1.jpg" alt="profile" />
            <span class="login-status online"></span>
          </div>
          <div class="nav-profile-text d-flex flex-column pr-3">
            <span class="font-weight-medium mb-2"><?= htmlspecialchars($_currentUser) ?></span>
            <span class="font-weight-normal">CRM Dashboard</span>
          </div>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="index.php">
          <i class="mdi mdi-home menu-icon"></i><span class="menu-title">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">
          <i class="mdi mdi-account-multiple menu-icon"></i><span class="menu-title">Clients</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
          <i class="mdi mdi-account-key menu-icon"></i><span class="menu-title">Leads</span><i class="menu-arrow"></i>
        </a>
        <div class="collapse" id="ui-basic">
          <ul class="nav flex-column sub-menu">
            <li class="nav-item"><a class="nav-link" href="#">ALL Leads</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Pipeline</a></li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#"><i class="mdi mdi-cards menu-icon"></i><span class="menu-title">Projects</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#"><i class="mdi mdi-sale menu-icon"></i><span class="menu-title">Billing</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="users_list.php">
          <i class="mdi mdi-account-plus menu-icon"></i><span class="menu-title">Users / Employees</span>
        </a>
      </li>
      <li class="nav-item">
        <span class="nav-link"><i class="mdi mdi-brightness-7 menu-icon"></i><span class="menu-title">Settings</span></span>
      </li>
      <li class="nav-item sidebar-actions">
        <div class="nav-link">
          <div class="mt-4">
            <p class="text-black">Important</p>
            <ul class="mt-4 pl-0"><li><a href="documentation/privacy.html">Privacy Policy</a></li></ul>
          </div>
        </div>
      </li>
    </ul>
  </nav>

  <!-- ══ PAGE BODY ══ -->
  <div class="container-fluid page-body-wrapper">

    <!-- Theme settings panel -->
    <div id="theme-settings" class="settings-panel">
      <i class="settings-close mdi mdi-close"></i>
      <p class="settings-heading">SIDEBAR SKINS</p>
      <div class="sidebar-bg-options selected" id="sidebar-default-theme"><div class="img-ss rounded-circle bg-light border mr-3"></div> Default</div>
      <div class="sidebar-bg-options" id="sidebar-dark-theme"><div class="img-ss rounded-circle bg-dark border mr-3"></div> Dark</div>
      <p class="settings-heading mt-2">HEADER SKINS</p>
      <div class="color-tiles mx-0 px-4"><div class="tiles light"></div><div class="tiles dark"></div></div>
    </div>

    <!-- ══ NAVBAR ══ -->
    <nav class="navbar col-lg-12 col-12 p-lg-0 fixed-top d-flex flex-row">
      <div class="navbar-menu-wrapper d-flex align-items-stretch justify-content-between">

        <!-- Mobile logo -->
        <a class="navbar-brand brand-logo-mini align-self-center d-lg-none" href="index.php">
          <img src="assets/images/logo-mini.svg" alt="logo" />
        </a>

        <!-- Desktop sidebar minimize toggle -->
        <button class="navbar-toggler navbar-toggler align-self-center mr-2 d-none d-lg-block" type="button" data-toggle="minimize">
          <i class="mdi mdi-menu"></i>
        </button>

        <ul class="navbar-nav">
          <!-- Notifications -->
          <li class="nav-item dropdown">
            <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-bell-outline"></i><span class="count count-varient1">7</span>
            </a>
            <div class="dropdown-menu navbar-dropdown navbar-dropdown-large preview-list" aria-labelledby="notificationDropdown">
              <h6 class="p-3 mb-0">Notifications</h6>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail"><img src="assets/images/faces/face4.jpg" alt="" class="profile-pic" /></div>
                <div class="preview-item-content"><p class="mb-0">Dany Miles <span class="text-small text-muted">commented on your photo</span></p></div>
              </a>
              <a class="dropdown-item preview-item">
                <div class="preview-thumbnail"><img src="assets/images/faces/face2.jpg" alt="" class="profile-pic" /></div>
                <div class="preview-item-content"><p class="mb-0">Alex <span class="text-small text-muted">just mentioned you</span></p></div>
              </a>
              <div class="dropdown-divider"></div>
              <p class="p-3 mb-0">View all activities</p>
            </div>
          </li>
          <!-- Messages -->
          <li class="nav-item dropdown d-none d-sm-flex">
            <a class="nav-link count-indicator dropdown-toggle" id="messageDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-email-outline"></i><span class="count count-varient2">5</span>
            </a>
            <div class="dropdown-menu navbar-dropdown navbar-dropdown-large preview-list" aria-labelledby="messageDropdown">
              <h6 class="p-3 mb-0">Messages</h6>
              <a class="dropdown-item preview-item">
                <div class="preview-item-content flex-grow"><span class="badge badge-pill badge-success">Request</span><p class="text-small text-muted ellipsis mb-0">Support needed for user123</p></div>
                <p class="text-small text-muted align-self-start">4:10 PM</p>
              </a>
              <h6 class="p-3 mb-0">See all activity</h6>
            </div>
          </li>
        </ul>

        <ul class="navbar-nav navbar-nav-right ml-lg-auto">
          <li class="nav-item dropdown d-none d-xl-flex border-0">
            <a class="nav-link dropdown-toggle" id="languageDropdown" href="#" data-toggle="dropdown">
              <i class="mdi mdi-earth"></i> English
            </a>
            <div class="dropdown-menu navbar-dropdown" aria-labelledby="languageDropdown">
              <a class="dropdown-item" href="#">French</a>
              <a class="dropdown-item" href="#">Spain</a>
              <a class="dropdown-item" href="#">Japanese</a>
            </div>
          </li>
          <li class="nav-item nav-profile dropdown border-0">
            <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown">
              <img class="nav-profile-img mr-2" alt="" src="assets/images/faces/face1.jpg" />
              <span class="profile-name"><?= htmlspecialchars($_currentUser) ?></span>
            </a>
            <div class="dropdown-menu navbar-dropdown w-100" aria-labelledby="profileDropdown">
              <a class="dropdown-item" href="#"><i class="mdi mdi-cached mr-2 text-success"></i> Activity Log</a>
              <a class="dropdown-item" href="logout.php"><i class="mdi mdi-logout mr-2 text-primary"></i> Sign out</a>
            </div>
          </li>
        </ul>

        <!-- ★ Mobile hamburger — triggers our custom JS below ★ -->
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" id="mobileMenuToggle" type="button">
          <span class="mdi mdi-menu"></span>
        </button>

      </div>
    </nav>

    <!-- ══ MAIN PANEL ══ -->
    <div class="main-panel">
      <div class="content-wrapper pb-0">
