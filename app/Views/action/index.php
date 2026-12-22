<?php
$activeMenu = 'apiAction';
$pageTitle = 'Search Users';

echo $this->include('layout/header');
?>

<style>
    .find-profiles {
        color: #29233d;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
    }

    .page-heading h4 {
        font-size: 21px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .page-heading p {
        font-size: 13px;
        color: #858198;
        margin: 0;
    }

    /* Search Card */

    .search-card {
        background: #fff;
        border: 1px solid #efedf4;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 30px;
        box-shadow: 0 4px 18px rgba(66,38,109,.04);
    }

    .search-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .search-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #f1e9fb;
        color: #6636a0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
    }

    .search-heading h5 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .search-heading small {
        font-size: 12px;
        color: #858198;
    }

    .form-label {
        font-size: 12px;
        font-weight: 650;
        color: #504766;
        margin-bottom: 8px;
    }

    .form-select {
        min-height: 44px;
        border: 1px solid #e8e3f0;
        border-radius: 9px;
        font-size: 13px;
        color: #29233d;
    }

    .form-select:focus {
        border-color: #9566c5;
        box-shadow: 0 0 0 3px rgba(102,54,160,.10);
    }

    .btn-search {
        min-height: 44px;
        background: #6636a0;
        color: #fff;
        border: none;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 650;
        transition: .2s;
    }

    .btn-search:hover {
        background: #42266d;
        color: #fff;
    }

    .btn-reset {
        min-height: 44px;
        border: 1px solid #e8e3f0;
        color: #6636a0;
        background: #fff;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .btn-reset:hover {
        background: #f1e9fb;
        color: #42266d;
    }

    /* Results Heading */

    .results-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .results-heading h5 {
        font-size: 16px;
        font-weight: 750;
        margin: 0;
    }

    .results-count {
        font-size: 12px;
        color: #6636a0;
        background: #f1e9fb;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 650;
    }

    /* Profile Cards */

    .profile-card {
        background: #fff;
        border: 1px solid #efedf4;
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
        cursor: pointer;
        transition: .25s ease;
        box-shadow: 0 3px 12px rgba(66,38,109,.04);
    }

    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(66,38,109,.12);
        border-color: #d9c6ed;
    }

    .profile-image-wrapper {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #f1e9fb;
    }

    .profile-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .35s ease;
    }

    .profile-card:hover .profile-img {
        transform: scale(1.05);
    }

    .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #9274b4;
        gap: 8px;
    }

    .no-image i {
        font-size: 42px;
    }

    .profile-id {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(56,32,95,.85);
        color: #fff;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 650;
        border-radius: 20px;
    }

    .profile-card-body {
        padding: 17px;
    }

    .profile-name {
        font-size: 15px;
        font-weight: 750;
        color: #29233d;
        margin-bottom: 13px;
        text-transform: capitalize;
        overflow-wrap: anywhere;
    }

    .profile-detail {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 12px;
        color: #858198;
        margin-bottom: 10px;
    }

    .profile-detail i {
        width: 15px;
        color: #8b5cbb;
        margin-top: 2px;
    }

    .profile-detail strong {
        color: #514961;
        font-weight: 650;
    }

    .view-profile {
        border-top: 1px solid #f0edf5;
        padding-top: 12px;
        margin-top: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #6636a0;
    }

    .profile-card:hover .view-profile {
        color: #ff62aa;
    }

    /* Empty State */

    .empty-state {
        background: #fff;
        border: 1px solid #efedf4;
        border-radius: 14px;
        text-align: center;
        padding: 55px 20px;
    }

    .empty-state i {
        font-size: 42px;
        color: #c7b1df;
        margin-bottom: 15px;
    }

    .empty-state h5 {
        font-size: 16px;
        font-weight: 700;
        color: #29233d;
    }

    .empty-state p {
        color: #858198;
        font-size: 13px;
        margin-bottom: 0;
    }

    @media(max-width: 576px) {
        .search-card {
            padding: 16px;
        }

        .profile-image-wrapper {
            height: 165px;
        }

        .profile-card-body {
            padding: 12px;
        }

        .profile-name {
            font-size: 13px;
        }

        .profile-detail {
            font-size: 11px;
        }
    }
</style>

<div class="find-profiles">

    <!-- Page Heading -->

    <div class="page-heading">

        <div>
            <h4>
                <i class="fa-solid fa-magnifying-glass me-2"
                   style="color:#6636a0;"></i>
                Find Profiles
            </h4>

            <p>Search and explore matching marriage profiles.</p>
        </div>

    </div>

    <!-- Flash Message -->

    <?php if (session()->getFlashdata('error')): ?>

        <div class="alert alert-danger border-0 shadow-sm"
             style="border-radius:10px;font-size:13px;">

            <i class="fa-solid fa-circle-exclamation me-2"></i>

            <?= esc(session()->getFlashdata('error')) ?>

        </div>

    <?php endif; ?>


    <!-- Search Section -->

    <div class="search-card">

        <div class="search-heading">

            <div class="search-icon">
                <i class="fa-solid fa-filter"></i>
            </div>

            <div>
                <h5>Search Preferences</h5>
                <small>Choose caste and gender to find matching profiles.</small>
            </div>

        </div>

        <form action="<?= site_url('api/action/search') ?>"
              method="get">

            <div class="row g-3">

                <!-- Caste -->

                <div class="col-lg-5 col-md-5">

                    <label class="form-label">
                        <i class="fa-solid fa-users me-1"></i>
                        Select Caste
                    </label>

                    <select name="caste_id"
                            class="form-select"
                            required>

                        <option value="">Select Caste</option>

                        <?php foreach ($castes as $caste): ?>

                            <option value="<?= esc($caste['id']) ?>"
                                <?= ($selectedCaste == $caste['id']) ? 'selected' : '' ?>>

                                <?= esc($caste['name']) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- Gender -->

                <div class="col-lg-5 col-md-5">

                    <label class="form-label">
                        <i class="fa-solid fa-venus-mars me-1"></i>
                        Select Gender
                    </label>

                    <select name="gender"
                            class="form-select"
                            required>

                        <option value="">Select Gender</option>

                        <option value="male"
                            <?= $selectedGender == 'male' ? 'selected' : '' ?>>

                            Male

                        </option>

                        <option value="female"
                            <?= $selectedGender == 'female' ? 'selected' : '' ?>>

                            Female

                        </option>

                    </select>

                </div>


                <!-- Search Button -->

                <div class="col-lg-2 col-md-2 d-flex align-items-end">

                    <button type="submit"
                            class="btn btn-search w-100">

                        <i class="fa-solid fa-magnifying-glass me-1"></i>
                        Search

                    </button>

                </div>

            </div>

        </form>

    </div>


    <!-- Search Results -->

    <?php if (!empty($users)): ?>

        <div class="results-heading">

            <h5>
                Matching Profiles
            </h5>

            <span class="results-count">

                <i class="fa-solid fa-users me-1"></i>

                <?= count($users) ?> Profiles Found

            </span>

        </div>


        <div class="row g-4">

            <?php foreach ($users as $user): ?>

                <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6">

                    <div class="profile-card"
                         role="link"
                         tabindex="0"
                         onclick="openProfile(<?= (int) $user['id'] ?>)"
                         onkeydown="if(event.key === 'Enter' || event.key === ' '){event.preventDefault();openProfile(<?= (int) $user['id'] ?>)}">

                        <!-- Profile Image -->

                        <div class="profile-image-wrapper">

                            <span class="profile-id">
                                ID #<?= esc($user['id']) ?>
                            </span>

                            <?php if (!empty($user['image'])): ?>

                                <img src="<?= esc($user['image']) ?>"
                                     class="profile-img"
                                     alt="Profile Image"
                                     loading="lazy">

                            <?php else: ?>

                                <div class="no-image">

                                    <i class="fa-solid fa-user-circle"></i>

                                    <span class="small">
                                        No Image Available
                                    </span>

                                </div>

                            <?php endif; ?>

                        </div>


                        <!-- Profile Information -->

                        <div class="profile-card-body">

                            <h5 class="profile-name">

                                <?= esc($user['name']) ?>

                            </h5>


                            <div class="profile-detail">

                                <i class="fa-solid fa-calendar-days"></i>

                                <span>
                                    <strong>DOB:</strong>
                                    <?= esc($user['dob'] ?: 'Not provided') ?>
                                </span>

                            </div>


                            <div class="profile-detail">

                                <i class="fa-solid fa-people-group"></i>

                                <span>
                                    <strong>Caste:</strong>
                                    <?= esc($user['caste_name'] ?? 'Not provided') ?>
                                </span>

                            </div>


                            <div class="view-profile">

                                <span>View Full Profile</span>

                                <i class="fa-solid fa-arrow-right"></i>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>


    <?php elseif ($selectedCaste && $selectedGender): ?>

        <!-- No Matching Results -->

        <div class="empty-state">

            <i class="fa-solid fa-user-slash d-block"></i>

            <h5>No Matching Profiles Found</h5>

            <p>
                No profiles match the selected caste and gender.
                Try searching with different preferences.
            </p>

        </div>


    <?php else: ?>

        <!-- Initial State -->

        <div class="empty-state">

            <i class="fa-solid fa-magnifying-glass d-block"></i>

            <h5>Find Your Matching Profiles</h5>

            <p>
                Select a caste and gender above and click Search
                to explore available profiles.
            </p>

        </div>

    <?php endif; ?>

</div>


<script>
    function openProfile(userId) {

        window.location.href =
            "<?= site_url('api/action/profile/') ?>" + userId;

    }
</script>


<?= $this->include('layout/footer') ?>
