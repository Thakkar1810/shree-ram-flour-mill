<?php
if(session_status() === PHP_SESSION_NONE){ session_start(); }
if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
include_once "config.php";
$adminName = isset($_SESSION['admin_name']) ? $_SESSION['admin_name'] : 'Admin';
$curAdminPage = basename($_SERVER['PHP_SELF']);

/* Live stats for sidebar */
$stat_orders   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders"))['n'];
$stat_pending  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM orders WHERE status='Pending'"))['n'];
$stat_products = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM products"))['n'];
$stat_users    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS n FROM users"))['n'];
$stat_revenue  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COALESCE(SUM(total),0) AS n FROM orders WHERE status='Delivered'"))['n'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo isset($pageTitle) ? $pageTitle.' | Admin' : 'Admin Panel'; ?> | Shree Ram Flour Mill</title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Segoe UI',Arial,sans-serif;background:#f0e8d8;color:#2d1a0e;display:flex;flex-direction:column;min-height:100vh;}
a{text-decoration:none;}

/* TOP BAR */
.adm-topbar{
    background:#3a1a08;
    color:#e8c97a;
    display:flex;align-items:center;justify-content:space-between;
    padding:0 28px;height:62px;position:sticky;top:0;z-index:200;
    box-shadow:0 2px 12px rgba(0,0,0,.3);
}
.adm-topbar-brand{display:flex;align-items:center;gap:12px;}
.adm-topbar-brand img{width:40px;height:40px;border-radius:50%;border:2px solid #e8c97a;object-fit:cover;}
.adm-topbar-brand h2{font-size:16px;color:#fff;font-weight:700;}
.adm-topbar-brand span{font-size:12px;color:#c49a6c;}
.adm-topbar-right{display:flex;align-items:center;gap:16px;}
.adm-admin-pill{
    display:flex;align-items:center;gap:8px;
    background:rgba(255,255,255,.08);
    border:1px solid rgba(232,201,122,.3);
    padding:7px 14px;border-radius:20px;
    font-size:13px;color:#e8c97a;
}
.adm-admin-pill svg{stroke:#e8c97a;}
.adm-logout-btn{
    background:#c0392b;color:#fff;
    padding:8px 16px;border-radius:8px;
    font-size:13px;font-weight:600;
    transition:background .2s;
}
.adm-logout-btn:hover{background:#a93226;}

/* LAYOUT */
.adm-layout{display:flex;flex:1;}

/* SIDEBAR */
.adm-sidebar{
    width:230px;background:#2d1a0e;flex-shrink:0;
    min-height:calc(100vh - 62px);
    padding:20px 0;
    position:sticky;top:62px;
    height:calc(100vh - 62px);
    overflow-y:auto;
}
.adm-sidebar-section{
    padding:6px 16px;
    font-size:11px;font-weight:700;
    text-transform:uppercase;letter-spacing:1px;
    color:rgba(232,201,122,.4);
    margin-top:14px;
}
.adm-nav-item{
    display:flex;align-items:center;gap:11px;
    padding:11px 20px;
    color:#c49a6c;font-size:14px;font-weight:500;
    transition:background .15s,color .15s;
    cursor:pointer;
    border-left:3px solid transparent;
}
.adm-nav-item:hover{background:rgba(255,255,255,.05);color:#e8c97a;}
.adm-nav-item.active{
    background:rgba(215,154,62,.12);
    color:#e8c97a;
    border-left-color:#d79a3e;
}
.adm-nav-item svg{stroke:currentColor;flex-shrink:0;}
.adm-badge{
    margin-left:auto;background:#c0392b;color:#fff;
    font-size:10px;font-weight:700;
    padding:2px 7px;border-radius:10px;
}
.adm-badge.orange{background:#d79a3e;}

/* MAIN CONTENT */
.adm-main{flex:1;padding:28px;min-width:0;}
.adm-page-title{
    font-size:22px;font-weight:800;color:#2d1a0e;
    margin-bottom:6px;
}
.adm-page-sub{font-size:14px;color:#9a7a55;margin-bottom:24px;}
.adm-breadcrumb{
    font-size:13px;color:#9a7a55;margin-bottom:20px;
}
.adm-breadcrumb a{color:#d79a3e;font-weight:600;}
</style>
</head>
<body>

<!-- TOP BAR -->
<div class="adm-topbar">
    <div class="adm-topbar-brand">
        <img src="imagess/logo.jpg.jpg" alt="Logo">
        <div>
            <h2>Shree Ram Flour Mill</h2>
            <span>Admin Panel</span>
        </div>
    </div>
    <div class="adm-topbar-right">
        <div class="adm-admin-pill">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
            <?php echo htmlspecialchars($adminName); ?>
        </div>
        <a href="Admin_logout.php" class="adm-logout-btn">Logout</a>
    </div>
</div>

<div class="adm-layout">
<!-- SIDEBAR -->
<aside class="adm-sidebar">
    <div class="adm-sidebar-section">Main</div>
    <a href="AdminDashboard.php" class="adm-nav-item <?php echo $curAdminPage=='AdminDashboard.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        Dashboard
    </a>

    <div class="adm-sidebar-section">Orders</div>
    <a href="Admin_Order.php" class="adm-nav-item <?php echo $curAdminPage=='Admin_Order.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        All Orders
        <?php if($stat_orders>0): ?><span class="adm-badge orange"><?php echo $stat_orders; ?></span><?php endif; ?>
    </a>
    <a href="Admin_pending.php" class="adm-nav-item <?php echo $curAdminPage=='Admin_pending.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        Pending Orders
        <?php if($stat_pending>0): ?><span class="adm-badge"><?php echo $stat_pending; ?></span><?php endif; ?>
    </a>

    <div class="adm-sidebar-section">Catalogue</div>
    <a href="Admin_product.php" class="adm-nav-item <?php echo $curAdminPage=='Admin_product.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 3H8l-2 4h12l-2-4z"/></svg>
        Products
        <span class="adm-badge orange"><?php echo $stat_products; ?></span>
    </a>

    <div class="adm-sidebar-section">Users</div>
    <a href="Admin_user.php" class="adm-nav-item <?php echo $curAdminPage=='Admin_user.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        All Users
        <span class="adm-badge orange"><?php echo $stat_users; ?></span>
    </a>

    <div class="adm-sidebar-section">Feedback</div>
    <a href="Admin_feedback.php" class="adm-nav-item <?php echo $curAdminPage=='Admin_feedback.php'?'active':''; ?>">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Customer Feedback
    </a>

    <div class="adm-sidebar-section">Site</div>
    <a href="home.php" target="_blank" class="adm-nav-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
        View Website
    </a>
</aside>

<!-- MAIN starts — closed by admin_footer.php -->
<main class="adm-main">
