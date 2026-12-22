
<?php
$activeMenu = 'advertisements';
$pageTitle = 'Advertisements';

echo $this->include('layout/header');
?>

<style>
    .advertisements-page {
        color: #29233d;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h3 {
        font-size: 21px;
        font-weight: 750;
        margin-bottom: 5px;
    }

    .page-header p {
        color: #858198 !important;
        font-size: 13px;
    }

    .add-btn {
        background: #6636a0;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 650;
        transition: .2s;
    }

    .add-btn:hover {
        background: #42266d;
        color: white;
    }

    .ad-card {
        background: white;
        border: 1px solid #efedf4;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 18px rgba(66,38,109,.05);
        height: 100%;
        transition: .25s;
    }

    .ad-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(66,38,109,.12);
    }

    .ad-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: #f1e9fb;
    }

    .ad-details {
        padding: 19px;
    }

    .ad-title {
        font-size: 16px;
        font-weight: 750;
        color: #29233d;
        margin-bottom: 12px;
        overflow-wrap: anywhere;
    }

    .ad-expiry {
        font-size: 12px;
        color: #858198;
        margin-bottom: 18px;
    }

    .ad-expiry i {
        color: #6636a0;
    }

    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-active {
        background: #e6f8ed;
        color: #16834a;
    }

    .status-expired {
        background: #fff0f0;
        color: #d04444;
    }

    .delete-btn {
        background: #fff0f0;
        color: #dc2626;
        border: none;
        border-radius: 8px;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 650;
        transition: .2s;
    }

    .delete-btn:hover {
        background: #dc2626;
        color: white;
    }

    .empty-state {
        background: white;
        border: 1px solid #efedf4;
        border-radius: 15px;
        padding: 55px 20px;
        text-align: center;
        color: #858198;
    }

    .empty-state i {
        color: #c8b6df;
    }

    .empty-state h5 {
        color: #29233d;
        font-weight: 700;
        margin-top: 12px;
    }

    .empty-state p {
        font-size: 13px;
    }

    @media(max-width: 576px) {
        .page-header h3 {
            font-size: 19px;
        }

        .add-btn {
            padding: 10px 13px;
            font-size: 12px;
        }

        .ad-image {
            height: 180px;
        }
    }
</style>


<div class="advertisements-page">

    <!-- Page Header -->

    <div class="page-header">

        <div>
            <h3>
                <i class="fa-solid fa-bullhorn me-2"
                   style="color:#6636a0;"></i>
                Advertisements
            </h3>

            <p class="mb-0">
                Manage your Marriage.Bureau advertisements.
            </p>
        </div>

        <a href="<?= base_url('advertisements/create') ?>"
           class="add-btn">

            <i class="fa-solid fa-plus me-2"></i>
            Add Advertisement

        </a>

    </div>


    <!-- Flash Messages -->

    <?php if (session()->getFlashdata('success')): ?>

        <div class="alert alert-success border-0 shadow-sm"
             style="border-radius:10px;font-size:13px;">

            <i class="fa-solid fa-circle-check me-2"></i>

            <?= esc(session()->getFlashdata('success')) ?>

        </div>

    <?php endif; ?>


    <?php if (session()->getFlashdata('error')): ?>

        <div class="alert alert-danger border-0 shadow-sm"
             style="border-radius:10px;font-size:13px;">

            <i class="fa-solid fa-circle-exclamation me-2"></i>

            <?= esc(session()->getFlashdata('error')) ?>

        </div>

    <?php endif; ?>


    <!-- Advertisement Cards -->

    <div class="row g-4">

        <?php if (!empty($advertisements)): ?>

            <?php foreach ($advertisements as $ad): ?>

                <?php
                $isExpired = !empty($ad['expiry_at'])
                    && strtotime($ad['expiry_at']) <= time();
                ?>

                <div class="col-xl-4 col-md-6 col-12">

                    <div class="ad-card">

                        <!-- Advertisement Image -->

                        <img
                            src="<?= base_url('advertisements/image/' . $ad['id']) ?>"
                            class="ad-image"
                            alt="<?= esc($ad['title']) ?>"
                            loading="lazy"
                        >

                        <!-- Advertisement Details -->

                        <div class="ad-details">

                            <h5 class="ad-title">
                                <?= esc($ad['title']) ?>
                            </h5>

                            <p class="ad-expiry">

                                <i class="fa-regular fa-calendar me-2"></i>

                                Expires:

                                <?= !empty($ad['expiry_at'])
                                    ? esc(date('d M Y, h:i A', strtotime($ad['expiry_at'])))
                                    : 'Not specified' ?>

                            </p>


                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <?php if ($isExpired): ?>

                                    <span class="status-badge status-expired">
                                        Expired
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge status-active">
                                        Active
                                    </span>

                                <?php endif; ?>


                                <form
                                    action="<?= base_url('advertisements/delete/' . $ad['id']) ?>"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this advertisement?')"
                                >

                                    <?= csrf_field() ?>

                                    <button type="submit"
                                            class="delete-btn">

                                        <i class="fa-solid fa-trash me-1"></i>
                                        Delete

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <!-- Empty State -->

            <div class="col-12">

                <div class="empty-state">

                    <i class="fa-solid fa-bullhorn fs-1"></i>

                    <h5>No Advertisements Found</h5>

                    <p>
                        You haven't added any advertisements yet.
                        Add your first advertisement to get started.
                    </p>

                    <a href="<?= base_url('advertisements/create') ?>"
                       class="add-btn d-inline-block mt-3">

                        <i class="fa-solid fa-plus me-2"></i>
                        Add Advertisement

                    </a>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>


<?= $this->include('layout/footer') ?>
