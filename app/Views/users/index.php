
<?php
$activeMenu = 'users';
?>

<?= $this->include('layout/header') ?>

<style>
    .users-page {
        width: 100%;
    }

    .users-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .users-heading h3 {
        font-size: 25px;
        font-weight: 700;
        color: #30234c;
        margin-bottom: 5px;
    }

    .users-heading p {
        color: #858198;
        font-size: 14px;
        margin: 0;
    }

    .add-user-btn {
        background: linear-gradient(135deg,#6636a0,#8749bd);
        color: white;
        padding: 12px 19px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .2s;
    }

    .add-user-btn:hover {
        color: white;
        background: #492575;
        transform: translateY(-2px);
    }

    .users-card {
        background: white;
        border: 1px solid #efedf4;
        border-radius: 15px;
        padding: 24px;
        box-shadow: 0 4px 20px rgba(40,30,80,.04);
    }

    .users-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .users-card-header h5 {
        font-weight: 700;
        font-size: 17px;
        color: #30234c;
        margin: 0;
    }

    .total-users {
        background: #f0e6ff;
        color: #713bb0;
        border-radius: 20px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
    }

    .users-table {
        width: 100%;
        margin: 0;
        vertical-align: middle;
    }

    .users-table thead th {
        background: #f8f5fc;
        color: #706b80;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .5px;
        font-weight: 700;
        padding: 15px 13px;
        white-space: nowrap;
        border-bottom: 1px solid #eeeaf4;
    }

    .users-table tbody td {
        padding: 15px 13px;
        color: #555166;
        font-size: 13px;
        white-space: nowrap;
        border-bottom: 1px solid #f0edf4;
    }

    .users-table tbody tr:last-child td {
        border-bottom: none;
    }

    .users-table tbody tr:hover {
        background: #fcfaff;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 39px;
        height: 39px;
        flex-shrink: 0;
        border-radius: 11px;
        background: #f0e6ff;
        color: #713bb0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .user-name {
        font-weight: 700;
        color: #30234c;
    }

    .user-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .user-status.active {
        background: #dcfce7;
        color: #15803d;
    }

    .user-status.inactive {
        background: #fee2e2;
        color: #dc2626;
    }

    .image-count {
        background: #eee5ff;
        color: #713bb0;
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .user-action {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 8px;
        text-decoration: none;
        margin: 0 2px;
        transition: .2s;
    }

    .user-action:hover {
        transform: translateY(-2px);
    }

    .view-action {
        background: #e5efff;
        color: #2563eb;
    }

    .delete-action {
        background: #ffe5e5;
        color: #dc2626;
    }

    .activate-action {
        background: #dcfce7;
        color: #15803d;
        border: none;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .deactivate-action {
        background: #fff0d9;
        color: #c27803;
        border: none;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
    }

    .empty-state {
        text-align: center;
        padding: 55px 15px;
    }

    .empty-state i {
        color: #cbb5e8;
    }

    .empty-state h5 {
        color: #30234c;
        font-weight: 700;
    }

    @media(max-width: 576px) {
        .users-heading h3 {
            font-size: 21px;
        }

        .users-card {
            padding: 15px;
            border-radius: 12px;
        }

        .users-card-header h5 {
            font-size: 15px;
        }

        .add-user-btn {
            padding: 10px 14px;
        }
    }
</style>

<div class="users-page">

    <!-- Heading -->
    <div class="users-heading">

        <div>
            <h3>
                <i class="fa-solid fa-users me-2"
                   style="color:#7546a5;"></i>
                Manage Users
            </h3>

            <p>View, manage and monitor registered users.</p>
        </div>

        <a href="<?= base_url('users/create') ?>"
           class="add-user-btn">

            <i class="fa-solid fa-plus"></i>
            Add New User

        </a>

    </div>

    <!-- Alerts -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa-solid fa-circle-check me-2"></i>
            <?= esc(session()->getFlashdata('success')) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa-solid fa-circle-exclamation me-2"></i>
            <?= esc(session()->getFlashdata('error')) ?>

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Users Card -->
    <div class="users-card">

        <div class="users-card-header">

            <h5>
                All Registered Users
                <span class="total-users ms-2">
                    <?= count($users) ?>
                </span>
            </h5>

            <small class="text-muted">
                <i class="fa-solid fa-database me-1"></i>
                User Records
            </small>

        </div>

        <div class="table-responsive">

            <table class="table users-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Details</th>
                        <th>Gender</th>
                        <th>Mobile</th>
                        <th>Status</th>
                        <th>Expiry Date</th>
                        <th>Images</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($users)): ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <td class="fw-bold">
                                #<?= esc($user['id']) ?>
                            </td>

                            <td>
                                <div class="user-info">

                                    <div class="user-avatar">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <span class="user-name">
                                        <?= esc($user['name']) ?>
                                    </span>

                                </div>
                            </td>

                            <td>
                                <?= esc(ucfirst($user['gender'])) ?>
                            </td>

                            <td>
                                <i class="fa-solid fa-phone me-1 text-muted"></i>
                                <?= esc($user['mobile']) ?>
                            </td>

                            <td>

                                <?php if ($user['status'] === 'active'): ?>

                                    <span class="user-status active">
                                        <i class="fa-solid fa-circle-check me-1"></i>
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="user-status inactive">
                                        <i class="fa-solid fa-circle-xmark me-1"></i>
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= !empty($user['expiry_at'])
                                    ? esc(date('d M Y', strtotime($user['expiry_at'])))
                                    : 'No Expiry' ?>
                            </td>

                            <td>
                                <span class="image-count">
                                    <i class="fa-regular fa-images me-1"></i>
                                    <?= esc($user['images_uploaded']) ?> / 4
                                </span>
                            </td>

                            <td class="text-center">

                                <!-- View -->
                                <a href="<?= base_url('api/action/profile/' . $user['id']) ?>"
                                   class="user-action view-action"
                                   title="View User">

                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <!-- Activate / Deactivate -->
                                <form action="<?= base_url('users/toggle-status/' . $user['id']) ?>"
                                      method="post"
                                      style="display:inline;">

                                    <?= csrf_field() ?>

                                    <?php if ($user['status'] === 'active'): ?>

                                        <button type="submit"
                                                class="deactivate-action"
                                                onclick="return confirm('Are you sure you want to deactivate this user?')">

                                            <i class="fa-solid fa-ban me-1"></i>
                                            Deactivate

                                        </button>

                                    <?php else: ?>

                                        <button type="submit"
                                                class="activate-action"
                                                onclick="return confirm('Are you sure you want to activate this user?')">

                                            <i class="fa-solid fa-check me-1"></i>
                                            Activate

                                        </button>

                                    <?php endif; ?>

                                </form>

                                <!-- Delete -->
                                <a href="<?= base_url('users/delete/' . $user['id']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to permanently delete this user and all their files?');">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">

                            <div class="empty-state">

                                <i class="fa-solid fa-users fs-1 mb-3"></i>

                                <h5>No Users Found</h5>

                                <p class="text-muted">
                                    There are no registered users yet.
                                </p>

                                <a href="<?= base_url('users/create') ?>"
                                   class="add-user-btn">

                                    <i class="fa-solid fa-plus"></i>
                                    Add First User

                                </a>

                            </div>

                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    function deleteUser(id) {
        if (confirm('Are you sure you want to delete this user?')) {
            alert('Delete functionality will be connected next.');
        }
    }
</script>

<?= $this->include('layout/footer') ?>
