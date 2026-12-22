
<?php
$user = $profile['user'];
$caste = $profile['caste'] ?? [];

$activeMenu = 'users';
$pageTitle = 'User Profile';

echo $this->include('layout/header');
?>

<style>
    .profile-page {
        color: #29233d;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-heading h4 {
        font-weight: 750;
        margin-bottom: 5px;
    }

    .page-heading p {
        color: #858198;
        font-size: 13px;
        margin: 0;
    }

    .btn-back {
        background: #6636a0;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 13px;
        text-decoration: none;
        transition: .2s;
    }

    .btn-back:hover {
        background: #42266d;
        color: white;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #efedf4;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(66,38,109,.05);
        margin-bottom: 25px;
    }

    .profile-card-header {
        padding: 19px 23px;
        border-bottom: 1px solid #f0edf5;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .header-icon {
        width: 39px;
        height: 39px;
        border-radius: 10px;
        background: #f1e9fb;
        color: #6636a0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-card-header h5 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .profile-card-body {
        padding: 23px;
    }

    .profile-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .info-item {
        padding: 15px;
        background: #faf9fd;
        border: 1px solid #f0edf5;
        border-radius: 10px;
    }

    .info-label {
        display: block;
        font-size: 11px;
        color: #858198;
        font-weight: 600;
        margin-bottom: 7px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 650;
        color: #29233d;
        word-break: break-word;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .status-active {
        background: #e6f8ed;
        color: #16834a;
    }

    .status-inactive {
        background: #fff0f0;
        color: #d04444;
    }

    .gallery-img {
        width: 100%;
        height: 210px;
        object-fit: cover;
        border-radius: 11px;
        transition: transform .3s;
    }

    .gallery-link {
        display: block;
        overflow: hidden;
        border-radius: 11px;
        background: #f1e9fb;
    }

    .gallery-link:hover .gallery-img {
        transform: scale(1.05);
    }

    .gallery-empty {
        text-align: center;
        padding: 35px 15px;
        background: #faf9fd;
        border-radius: 10px;
        color: #858198;
        font-size: 13px;
        width: 100%;
    }

    .gallery-empty i {
        display: block;
        font-size: 32px;
        color: #c8b6df;
        margin-bottom: 10px;
    }

    .biodata-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px;
        background: #faf9fd;
        border: 1px solid #f0edf5;
        border-radius: 11px;
        margin-bottom: 12px;
    }

    .biodata-icon {
        width: 43px;
        height: 43px;
        flex-shrink: 0;
        border-radius: 10px;
        background: #f1e9fb;
        color: #6636a0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .biodata-name {
        font-size: 13px;
        font-weight: 650;
        color: #29233d;
        overflow-wrap: anywhere;
    }

    .biodata-link {
        margin-left: auto;
        color: #6636a0;
        font-size: 13px;
        text-decoration: none;
        font-weight: 650;
        white-space: nowrap;
    }

    .biodata-link:hover {
        color: #ff62aa;
    }

    @media(max-width: 576px) {
        .profile-info {
            grid-template-columns: 1fr;
        }

        .profile-card-body {
            padding: 16px;
        }

        .profile-card-header {
            padding: 16px;
        }

        .gallery-img {
            height: 145px;
        }

        .biodata-item {
            gap: 9px;
        }

        .biodata-link {
            font-size: 11px;
        }
    }
</style>

<div class="profile-page">

    <!-- Page Heading -->
    <div class="page-heading">

        <div>
            <h4>User Profile</h4>
            <p>View complete user information and uploaded documents.</p>
        </div>

        <a href="<?= site_url('api/action') ?>" class="btn-back">
            <i class="fa-solid fa-arrow-left me-2"></i>
            Back
        </a>

    </div>

    <!-- User Information -->
    <div class="profile-card">

        <div class="profile-card-header">
            <div class="header-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <h5>Personal Information</h5>
        </div>

        <div class="profile-card-body">

            <div class="profile-info">

                <div class="info-item">
                    <span class="info-label">User ID</span>
                    <div class="info-value">
                        #<?= esc($user['id']) ?>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Full Name</span>
                    <div class="info-value">
                        <?= esc($user['name'] ?: 'Not provided') ?>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Gender</span>
                    <div class="info-value">
                        <?= esc(ucfirst($user['gender'] ?: 'Not provided')) ?>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Date of Birth</span>
                    <div class="info-value">
                        <?= esc($user['dob'] ?: 'Not provided') ?>
                    </div>
                </div>

                <div class="info-item">
                    <span class="info-label">Caste</span>
                    <div class="info-value">
                        <?= esc($caste['name'] ?? 'Not provided') ?>
                    </div>
                </div>

                <?php if ($isAdmin): ?>

                    <div class="info-item">
                        <span class="info-label">Mobile Number</span>
                        <div class="info-value">
                            <i class="fa-solid fa-phone me-2 text-secondary"></i>
                            <?= esc($user['mobile'] ?: 'Not provided') ?>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Account Status</span>
                        <div class="info-value">

                            <span class="status-badge <?= strtolower($user['status']) === 'active' ? 'status-active' : 'status-inactive' ?>">
                                <?= esc(ucfirst($user['status'])) ?>
                            </span>

                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Account Expiry</span>
                        <div class="info-value">
                            <?= esc($user['expiry_at'] ?: 'Not provided') ?>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Images Uploaded</span>
                        <div class="info-value">
                            <i class="fa-regular fa-images me-2 text-secondary"></i>
                            <?= esc($user['images_uploaded'] ?? 0) ?>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Created At</span>
                        <div class="info-value">
                            <?= esc($user['created_at'] ?: 'Not provided') ?>
                        </div>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Last Updated</span>
                        <div class="info-value">
                            <?= esc($user['updated_at'] ?: 'Not provided') ?>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>

    <!-- User Images -->
    <div class="profile-card">

        <div class="profile-card-header">

            <div class="header-icon">
                <i class="fa-solid fa-images"></i>
            </div>

            <div>
                <h5>User Photos</h5>
                <small class="text-secondary">Uploaded profile photographs</small>
            </div>

        </div>

        <div class="profile-card-body">

            <div class="row g-3">

                <?php if (!empty($profile['images'])): ?>

                    <?php foreach ($profile['images'] as $image): ?>

                        <div class="col-lg-3 col-md-4 col-6">

                            <a href="<?= esc($image['url']) ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="gallery-link">

                                <img src="<?= esc($image['url']) ?>"
                                     class="gallery-img"
                                     alt="User Photo"
                                     loading="lazy">

                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="col-12">

                        <div class="gallery-empty">
                            <i class="fa-regular fa-image"></i>
                            No profile photographs uploaded yet.
                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>

    <!-- Biodata -->
    <div class="profile-card">

        <div class="profile-card-header">

            <div class="header-icon">
                <i class="fa-solid fa-file-pdf"></i>
            </div>

            <div>
                <h5>Biodata Documents</h5>
                <small class="text-secondary">User uploaded biodata files</small>
            </div>

        </div>

        <div class="profile-card-body">

            <?php if (!empty($profile['biodata'])): ?>

                <?php foreach ($profile['biodata'] as $file): ?>

                    <div class="biodata-item">

                        <div class="biodata-icon">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>

                        <div class="flex-grow-1">
                            <div class="biodata-name">
                                <?= esc(basename($file['bio_data_name'])) ?>
                            </div>

                            <small class="text-secondary">
                                Biodata Document
                            </small>
                        </div>

                        <a href="<?= esc($file['url']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="biodata-link">

                            <i class="fa-solid fa-eye me-1"></i>
                            View

                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="gallery-empty">
                    <i class="fa-regular fa-file-lines"></i>
                    No biodata document uploaded yet.
                </div>

            <?php endif; ?>

        </div>
    </div>

</div>

<?= $this->include('layout/footer') ?>
