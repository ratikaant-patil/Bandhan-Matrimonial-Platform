
<?php
$activeMenu = 'dashboard';
?>

<?= $this->include('layout/header') ?>

<style>
    /* Dashboard */

    .dashboard-page {
        width: 100%;
    }

    .welcome-banner {
        background: linear-gradient(120deg, #42266d, #7546a5, #9860c6);
        border-radius: 20px;
        padding: 35px 38px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(82, 42, 130, .16);
    }

    .welcome-banner::before {
        content: "";
        position: absolute;
        width: 250px;
        height: 250px;
        border: 40px solid rgba(255,255,255,.07);
        border-radius: 50%;
        right: 60px;
        top: -120px;
    }

    .welcome-banner::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
        right: -35px;
        bottom: -100px;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
    }

    .welcome-tag {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }

    .welcome-banner h2 {
        font-size: 30px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .welcome-banner p {
        color: rgba(255,255,255,.8);
        font-size: 14px;
        margin-bottom: 0;
        max-width: 550px;
    }

    .welcome-icon {
        position: absolute;
        right: 80px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 90px;
        color: rgba(255,255,255,.15);
        z-index: 1;
    }

    /* Section Heading */

    .section-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .section-heading h4 {
        font-size: 18px;
        font-weight: 800;
        color: #30234c;
        margin-bottom: 5px;
    }

    .section-heading p {
        color: #9290a3;
        font-size: 12px;
        margin: 0;
    }

    .today-date {
        background: white;
        border: 1px solid #eeeaf4;
        border-radius: 9px;
        padding: 9px 14px;
        color: #69637c;
        font-size: 12px;
        font-weight: 600;
    }

    /* Statistic Cards */

    .dashboard-stat {
        background: white;
        border: 1px solid #efedf4;
        border-radius: 17px;
        padding: 23px;
        min-height: 185px;
        height: 100%;
        transition: .3s ease;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(40,30,80,.035);
    }

    .dashboard-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(40,30,80,.09);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
    }

    .stat-icon {
        width: 49px;
        height: 49px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .stat-label {
        font-size: 13px;
        color: #89869b;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .stat-number {
        font-size: 32px;
        font-weight: 800;
        color: #30234c;
        margin: 0;
    }

    .stat-bottom {
        font-size: 11px;
        color: #aaa6b8;
        margin-top: 10px;
    }

    .stat-bottom i {
        margin-right: 5px;
    }

    .male-card .stat-icon {
        background: #e8f2ff;
        color: #3182e8;
    }

    .female-card .stat-icon {
        background: #ffe9f4;
        color: #e94b9c;
    }

    .inactive-card .stat-icon {
        background: #fff1df;
        color: #ee982e;
    }

    .advertisement-card .stat-icon {
        background: #f0e6ff;
        color: #8245bf;
    }

    .male-card {
        border-top: 3px solid #3182e8;
    }

    .female-card {
        border-top: 3px solid #e94b9c;
    }

    .inactive-card {
        border-top: 3px solid #ee982e;
    }

    .advertisement-card {
        border-top: 3px solid #8245bf;
    }

    /* Quick Actions */

    .quick-actions-card,
    .activity-card {
        background: white;
        border: 1px solid #efedf4;
        border-radius: 16px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 4px 18px rgba(40,30,80,.035);
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid #f0edf5;
        border-radius: 12px;
        text-decoration: none;
        margin-top: 12px;
        transition: .2s;
    }

    .quick-action:hover {
        background: #faf7ff;
        border-color: #e2d3f4;
        transform: translateX(3px);
    }

    .quick-action-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #f0e6ff;
        color: #713bb0;
        font-size: 17px;
    }

    .quick-action h6 {
        font-size: 13px;
        font-weight: 700;
        color: #30234c;
        margin: 0 0 4px;
    }

    .quick-action p {
        font-size: 11px;
        color: #9692a5;
        margin: 0;
    }

    .quick-action-arrow {
        margin-left: auto;
        color: #aaa5b8;
        font-size: 13px;
    }

    /* Activity */

    .activity-empty {
        padding: 35px 15px;
        text-align: center;
    }

    .activity-empty i {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f4edfc;
        color: #8653b7;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .activity-empty h6 {
        color: #48415e;
        font-weight: 700;
        font-size: 14px;
    }

    .activity-empty p {
        color: #9995a8;
        font-size: 12px;
        margin: 0;
    }

    /* Responsive */

    @media(max-width: 768px) {
        .welcome-banner {
            padding: 27px 23px;
        }

        .welcome-banner h2 {
            font-size: 24px;
        }

        .welcome-icon {
            right: 20px;
            font-size: 65px;
            opacity: .6;
        }

        .dashboard-stat {
            padding: 19px;
            min-height: 165px;
        }

        .stat-number {
            font-size: 28px;
        }
    }

    @media(max-width: 480px) {
        .welcome-icon {
            display: none;
        }

        .welcome-banner h2 {
            font-size: 22px;
        }

        .section-heading h4 {
            font-size: 16px;
        }

        .quick-actions-card,
        .activity-card {
            padding: 17px;
        }
    }
</style>

<div class="dashboard-page">

    <!-- Welcome Banner -->

    <div class="welcome-banner">

        <div class="welcome-content">

            <span class="welcome-tag">
                <i class="fa-solid fa-sparkles me-2"></i>
                ADMIN OVERVIEW
            </span>

            <h2>
                Welcome Back,
                <?= esc(session()->get('admin_name') ?? 'Admin') ?>!
            </h2>

            <p>
                Manage your Marriage Bureau platform, monitor registered
                members and keep everything running smoothly from one place.
            </p>

        </div>

        <i class="fa-solid fa-heart welcome-icon"></i>

    </div>


    <!-- Statistics Heading -->

    <div class="section-heading">

        <div>
            <h4>Dashboard Overview</h4>
            <p>Here's a quick overview of your platform.</p>
        </div>

        <div class="today-date">
            <i class="fa-regular fa-calendar me-2"></i>
            <?= date('d M Y') ?>
        </div>

    </div>


    <!-- Statistics Cards -->

    <div class="row g-4 mb-4">

        <!-- Male Users -->

        <div class="col-xl-3 col-md-6 col-sm-6 col-12">

            <div class="dashboard-stat male-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <i class="fa-solid fa-ellipsis text-muted"></i>

                </div>

                <div class="stat-label">Total Male Users</div>

                <h3 class="stat-number"><?= $totalMale; ?></h3>

                <div class="stat-bottom">
                    <i class="fa-solid fa-users"></i>
                    Registered male members
                </div>

            </div>

        </div>


        <!-- Female Users -->

        <div class="col-xl-3 col-md-6 col-sm-6 col-12">

            <div class="dashboard-stat female-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        <i class="fa-solid fa-user"></i>
                    </div>

                    <i class="fa-solid fa-ellipsis text-muted"></i>

                </div>

                <div class="stat-label">Total Female Users</div>

                <h3 class="stat-number"><?= $totalFemale; ?></h3>

                <div class="stat-bottom">
                    <i class="fa-solid fa-users"></i>
                    Registered female members
                </div>

            </div>

        </div>


        <!-- Inactive Users -->

        <div class="col-xl-3 col-md-6 col-sm-6 col-12">

            <div class="dashboard-stat inactive-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        <i class="fa-solid fa-user-slash"></i>
                    </div>

                    <i class="fa-solid fa-ellipsis text-muted"></i>

                </div>

                <div class="stat-label">Inactive Users</div>

                <h3 class="stat-number"><?= $inactiveUsers ; ?></h3>

                <div class="stat-bottom">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    Currently inactive members
                </div>

            </div>

        </div>


        <!-- Advertisements -->

        <div class="col-xl-3 col-md-6 col-sm-6 col-12">

            <div class="dashboard-stat advertisement-card">

                <div class="stat-top">

                    <div class="stat-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>

                    <i class="fa-solid fa-ellipsis text-muted"></i>

                </div>

                <div class="stat-label">Advertisements</div>

                <h3 class="stat-number"><?= $advertisement ; ?></h3>

                <div class="stat-bottom">
                    <i class="fa-solid fa-rectangle-ad"></i>
                    Total advertisements
                </div>

            </div>

        </div>

    </div>


    <!-- Bottom Dashboard Sections -->

    <div class="row g-4">

        <!-- Quick Actions -->

        <div class="col-lg-5 col-12">

            <div class="quick-actions-card">

                <div class="section-heading mb-3">

                    <div>
                        <h4>Quick Actions</h4>
                        <p>Frequently used admin options.</p>
                    </div>

                    <i class="fa-solid fa-bolt text-warning fs-5"></i>

                </div>


                <a href="<?= base_url('users/create') ?>"
                   class="quick-action">

                    <div class="quick-action-icon">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>

                    <div>
                        <h6>Add New User</h6>
                        <p>Register a new marriage profile.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-action-arrow"></i>

                </a>


                <a href="<?= base_url('users') ?>"
                   class="quick-action">

                    <div class="quick-action-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <h6>Manage Users</h6>
                        <p>View all registered members.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-action-arrow"></i>

                </a>


                <a href="<?= base_url('advertisements') ?>"
                   class="quick-action">

                    <div class="quick-action-icon">
                        <i class="fa-solid fa-bullhorn"></i>
                    </div>

                    <div>
                        <h6>Advertisements</h6>
                        <p>Manage platform advertisements.</p>
                    </div>

                    <i class="fa-solid fa-chevron-right quick-action-arrow"></i>

                </a>

            </div>

        </div>


        <!-- Recent Activity -->

        <div class="col-lg-7 col-12">

            <div class="activity-card">

                <div class="section-heading mb-3">

                    <div>
                        <h4>Recent Activity</h4>
                        <p>Latest updates from your platform.</p>
                    </div>

                    <i class="fa-solid fa-clock-rotate-left text-muted fs-5"></i>

                </div>

                <div class="activity-empty">

                    <i class="fa-solid fa-chart-line"></i>

                    <h6>No Recent Activity</h6>

                    <p>
                        Your recent platform activities will appear here.
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<?= $this->include('layout/footer') ?>
