
<?= $this->include('layout/header') ?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .page-header h3 {
        font-weight: 700;
    }

    .add-btn {
        background: #6636a0;
        color: white;
        border-radius: 9px;
        padding: 11px 20px;
        text-decoration: none;
    }

    .add-btn:hover {
        background: #492575;
        color: white;
    }

    .ad-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        height: 100%;
        transition: 0.3s;
    }

    .ad-card:hover {
        transform: translateY(-5px);
    }

    .ad-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
        background: #f1edf7;
    }

    .ad-details {
        padding: 20px;
    }

    .delete-btn {
        background: #ffe5e5;
        color: #dc2626;
        border: none;
        border-radius: 8px;
        padding: 9px 15px;
    }

    .empty-state {
        background: white;
        border-radius: 15px;
        padding: 60px 20px;
        text-align: center;
        color: #888;
    }
</style>

<div class="page-header">

    <div>
        <h3>Advertisements</h3>
        <p class="text-muted mb-0">
            Manage your Marriage Bureau advertisements.
        </p>
    </div>

    <a href="<?= base_url('advertisements/create') ?>" class="add-btn">
        <i class="fa-solid fa-plus me-2"></i>
        Add Advertisement
    </a>

</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="row g-4">

    <?php if (!empty($advertisements)): ?>

        <?php foreach ($advertisements as $ad): ?>

            <div class="col-xl-4 col-md-6 col-12">

                <div class="ad-card">

                    <img
                        src="<?= base_url('advertisements/image/' . $ad['id']) ?>"
                        class="ad-image"
                        alt="<?= esc($ad['title']) ?>"
                    >

                    <div class="ad-details">

                        <h5 class="fw-bold">
                            <?= esc($ad['title']) ?>
                        </h5>

                        <p class="text-muted mb-3">
                            <i class="fa-regular fa-calendar me-2"></i>
                            Expires:
                            <?= esc(date('d M Y, h:i A', strtotime($ad['expiry_at']))) ?>
                        </p>

                        <div class="d-flex justify-content-between align-items-center">

                            <span class="badge bg-success">
                                Active
                            </span>

                            <form action="<?= base_url('advertisements/delete/' . $ad['id']) ?>"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this advertisement?')">

                                <?= csrf_field() ?>

                                <button type="submit" class="delete-btn">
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

        <div class="col-12">
            <div class="empty-state">
                <i class="fa-solid fa-bullhorn fs-1 mb-3"></i>
                <h5>No Advertisements Found</h5>
                <p>Add your first advertisement to get started.</p>

                <a href="<?= base_url('advertisements/create') ?>" class="add-btn">
                    Add Advertisement
                </a>
            </div>
        </div>

    <?php endif; ?>

</div>

</main>
</div>

</body>
</html>
