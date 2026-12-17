<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Marriage.Bureau</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f5f5ff;
            font-family: Arial, sans-serif;
            color: #252447;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: linear-gradient(180deg, #42266d, #63349a);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
            z-index: 1000;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 55px;
        }

        .brand span {
            color: #ff4da6;
        }

        .sidebar a {
            display: block;
            color: #eee5ff;
            text-decoration: none;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 10px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #7546a5;
            color: white;
        }

        .sidebar a i {
            width: 28px;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .content {
            padding: 40px 35px;
            flex: 1;
        }

        .welcome h1 {
            font-size: 34px;
            font-weight: 700;
        }

        .welcome p {
            color: #77799e;
            font-size: 17px;
        }

        .stat-card {
            border-radius: 20px;
            padding: 25px;
            min-height: 220px;
            background: white;
            border: 1px solid #eee;
            box-shadow: 0 8px 25px rgba(40,30,80,0.05);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(40,30,80,0.10);
        }

        .stat-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .stat-card h5 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            font-size: 42px;
            font-weight: 700;
            margin: 0;
        }

        .male {
            background: #f0f7ff;
            border-color: #d6eaff;
        }

        .male .stat-icon {
            background: #d5eaff;
            color: #2583f5;
        }

        .male h2 { color: #2583f5; }

        .female {
            background: #fff3fb;
            border-color: #fbdcf0;
        }

        .female .stat-icon {
            background: #fbd8ee;
            color: #e9369b;
        }

        .female h2 { color: #e9369b; }

        .inactive {
            background: #fff8ef;
            border-color: #ffe6c8;
        }

        .inactive .stat-icon {
            background: #ffe5c6;
            color: #f39432;
        }

        .inactive h2 { color: #f39432; }

        .advertisements {
            background: #f8f2ff;
            border-color: #eadbff;
        }

        .advertisements .stat-icon {
            background: #ead8ff;
            color: #813bd1;
        }

        .advertisements h2 { color: #813bd1; }

        footer {
            background: white;
            padding: 22px 30px;
            color: #77799e;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: none;
            font-size: 23px;
        }

        @media(max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                transition: 0.3s;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .content {
                padding: 30px 20px;
            }
        }

        @media(max-width: 576px) {
            .welcome h1 {
                font-size: 26px;
            }

            .welcome p {
                font-size: 15px;
            }

            .topbar {
                padding: 0 18px;
            }

            footer {
                padding: 18px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <i class="fa-solid fa-heart"></i>
            Marriage<span>.Bureau</span>
        </div>

        <a href="<?= base_url('dashboard') ?>" class="active">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <a href="#">
            <i class="fa-solid fa-users"></i> Users
        </a>

        <a href="#">
            <i class="fa-solid fa-bullhorn"></i> Advertisements
        </a>

        <a href="#">
            <i class="fa-solid fa-gear"></i> Settings
        </a>

        <hr class="my-4">

        <a href="<?= base_url('logout') ?>">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>

    </aside>