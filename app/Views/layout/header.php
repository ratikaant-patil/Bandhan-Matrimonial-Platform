
<?php
$activeMenu = $activeMenu ?? 'dashboard';
$adminName = session()->get('admin_name') ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Panel | Marriage.Bureau</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6636a0;
            --primary-dark: #42266d;
            --primary-light: #f1e9fb;
            --text-dark: #29233d;
            --text-muted: #858198;
            --body-bg: #f7f7fc;
            --sidebar-width: 260px;
            --topbar-height: 75px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: Arial, sans-serif;
            background: var(--body-bg);
            color: var(--text-dark);
        }

        body {
            overflow-x: hidden;
        }

        /* Sidebar */

        .admin-sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            background: linear-gradient(180deg, #38205f, #63349a);
            padding: 25px 17px;
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
        }

        .admin-brand {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
            color: white;
            margin-bottom: 30px;
            white-space: nowrap;
        }

        .admin-brand i {
            color: #ff62aa;
            margin-right: 9px;
        }

        .admin-brand span {
            color: #ff62aa;
        }

        .sidebar-label {
            color: #c9b5e3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 14px;
            margin: 15px 0 12px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            margin-bottom: 7px;
            border-radius: 10px;
            color: #e9def8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-link i {
            width: 21px;
            font-size: 16px;
            text-align: center;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(255,255,255,.17);
            color: white;
        }

        .sidebar-link.active {
            box-shadow: inset 3px 0 #ff62aa;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,.2);
            margin: 18px 0;
        }

        /* Mobile overlay */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,10,30,.5);
            z-index: 1040;
        }

        /* Main content */

        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin .3s ease;
        }

        /* Topbar */

        .admin-topbar {
            height: var(--topbar-height);
            min-height: var(--topbar-height);
            background: #fff;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #efedf4;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 9px;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 18px;
        }

        .topbar-heading {
            font-size: 17px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .topbar-subtitle {
            color: var(--text-muted);
            font-size: 12px;
            margin: 3px 0 0;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .profile-avatar {
            height: 41px;
            width: 41px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .profile-role {
            display: block;
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Page area */

        .admin-content {
            width: 100%;
            flex: 1;
            padding: 30px 32px;
            min-width: 0;
        }

        .admin-footer {
            background: #fff;
            padding: 17px 32px;
            border-top: 1px solid #efedf4;
            color: var(--text-muted);
            font-size: 12px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        /* Responsive */

        @media(max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
            }

            .admin-main {
                margin-left: 0;
            }

            .menu-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .admin-topbar {
                padding: 0 20px;
            }

            .admin-content {
                padding: 25px 20px;
            }

            .admin-footer {
                padding: 17px 20px;
            }
        }

        @media(max-width: 576px) {
            .admin-topbar {
                height: 65px;
                min-height: 65px;
                padding: 0 14px;
            }

            .topbar-subtitle {
                display: none;
            }

            .topbar-heading {
                font-size: 15px;
            }

            .profile-name {
                display: none;
            }

            .profile-role {
                display: none;
            }

            .admin-content {
                padding: 20px 13px;
            }

            .admin-footer {
                padding: 15px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<!-- Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">

    <div class="admin-brand">
        <i class="fa-solid fa-heart"></i>
        Ban<span>Dhan</span>
    </div>

    <div class="sidebar-label">MAIN MENU</div>

    <a href="<?= base_url('dashboard') ?>"
       class="sidebar-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
        <i class="fa-solid fa-house"></i>
        Dashboard
    </a>

    <a href="<?= base_url('users') ?>"
       class="sidebar-link <?= $activeMenu === 'users' ? 'active' : '' ?>">
        <i class="fa-solid fa-users"></i>
        Manage Users
    </a>

    <a href="<?= base_url('/api/action') ?>"
   class="sidebar-link <?= $activeMenu === 'apiAction' ? 'active' : '' ?>">
    <i class="fa-solid fa-magnifying-glass"></i>
    Search Users
</a>

    <a href="<?= base_url('advertisements') ?>"
       class="sidebar-link <?= $activeMenu === 'advertisements' ? 'active' : '' ?>">
        <i class="fa-solid fa-bullhorn"></i>
        Advertisements
    </a>

    <div class="sidebar-label">PREFERENCES</div>

    <a href="<?= base_url('settings') ?>"
       class="sidebar-link <?= $activeMenu === 'settings' ? 'active' : '' ?>">
        <i class="fa-solid fa-gear"></i>
        Settings
    </a>

    <div class="sidebar-bottom">

        <hr class="sidebar-divider">

        <a href="<?= base_url('logout') ?>" class="sidebar-link">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>

    </div>

</aside>

<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"
     onclick="closeAdminSidebar()"></div>

<!-- Main Content -->
<div class="admin-main">

    <!-- Topbar -->
    <header class="admin-topbar">

        <div class="topbar-left">

            <button class="menu-toggle"
                    type="button"
                    onclick="toggleAdminSidebar()"
                    aria-label="Toggle navigation">

                <i class="fa-solid fa-bars"></i>

            </button>

            <div>
                <h6 class="topbar-heading">Admin Dashboard</h6>
                <p class="topbar-subtitle">Welcome to Marriage.Bureau</p>
            </div>

        </div>

        <div class="admin-profile">

            <div class="profile-avatar">
                <i class="fa-solid fa-user"></i>
            </div>

            <div>
                <div class="profile-name">
                    <?= esc($adminName) ?>
                </div>
                <span class="profile-role">Administrator</span>
            </div>

        </div>

    </header>

    <!-- Page content starts here -->
    <main class="admin-content">
