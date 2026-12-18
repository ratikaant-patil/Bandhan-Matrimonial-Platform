
<?php
$activeMenu = 'users';
?>

<?= $this->include('layout/header') ?>

<style>
    .create-user-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .page-heading {
        margin-bottom: 24px;
    }

    .page-heading h2 {
        color: #25213d;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .page-heading p {
        color: #858399;
        margin-bottom: 0;
        font-size: 14px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #eeeaf5;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(40, 30, 80, .05);
        overflow: hidden;
    }

    .form-card-header {
        padding: 22px 28px;
        border-bottom: 1px solid #f0edf5;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .form-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: #f0eaff;
        color: #7045c5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .form-card-header h5 {
        font-size: 17px;
        font-weight: 700;
        color: #30294b;
        margin: 0 0 4px;
    }

    .form-card-header p {
        color: #9692a6;
        font-size: 13px;
        margin: 0;
    }

    .form-card-body {
        padding: 28px;
    }

    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #49377a;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #4b4760;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        min-height: 45px;
        border: 1px solid #e8e4ef;
        border-radius: 9px;
        font-size: 14px;
        box-shadow: none !important;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #9874df;
        box-shadow: 0 0 0 3px rgba(112, 69, 197, .09) !important;
    }

    input[type="file"].form-control {
        padding: 9px 12px;
    }

    .form-hint {
        display: block;
        color: #9692a6;
        font-size: 12px;
        margin-top: 7px;
    }

    .form-divider {
        border-color: #eeeaf5;
        margin: 25px 0;
        opacity: 1;
    }

    .upload-box {
        background: #faf9fd;
        border: 1px dashed #cfc3e9;
        border-radius: 12px;
        padding: 18px;
    }

    .upload-box i {
        color: #8059cb;
        font-size: 22px;
        margin-bottom: 10px;
    }

    .upload-box p {
        color: #77728b;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .image-preview-item {
        width: 75px;
        height: 75px;
        border-radius: 9px;
        object-fit: cover;
        border: 1px solid #e8e4ef;
    }

    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 28px;
    }

    .btn-save {
        background: linear-gradient(135deg, #7045c5, #8b5de0);
        color: #fff;
        border: 0;
        border-radius: 9px;
        padding: 11px 25px;
        font-size: 14px;
        font-weight: 600;
    }

    .btn-save:hover {
        color: #fff;
        background: #6036b4;
    }

    .btn-cancel {
        background: #f2eff8;
        color: #66528e;
        border-radius: 9px;
        padding: 11px 20px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #e9e2f5;
        color: #51358a;
    }

    .required-star {
        color: #dc3545;
    }

    @media (max-width: 576px) {
        .form-card-header {
            padding: 18px;
        }

        .form-card-body {
            padding: 18px;
        }

        .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .form-actions a,
        .form-actions button {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="create-user-page">

    <div class="page-heading">
        <h2>Add New User</h2>
        <p>Create a new marriage bureau profile and upload user documents.</p>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= esc(session()->getFlashdata('success')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= esc(session()->getFlashdata('error')) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-card">

        <div class="form-card-header">
            <div class="form-icon">
                <i class="fa-solid fa-user-plus"></i>
            </div>

            <div>
                <h5>User Information</h5>
                <p>Enter the basic details of the user.</p>
            </div>
        </div>

        <div class="form-card-body">

            <form action="<?= base_url('users/store') ?>"
                  method="POST"
                  enctype="multipart/form-data">

                <?= csrf_field() ?>

                <div class="section-title">
                    <i class="fa-solid fa-user"></i>
                    Personal Details
                </div>

                <div class="row g-3">

                <div class="col-md-6">
                        <label class="form-label">
                            Full Name <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter full name"
                               value="<?= esc(old('name') ?? '') ?>"
                               required>
                    </div>


                    <div class="col-md-6">
                        <label class="form-label">
                            Gender <span class="required-star">*</span>
                        </label>

                        <select name="gender" class="form-select" required>
                            <option value="">Select Gender</option>
                            <option value="male" <?= old('gender') === 'male' ? 'selected' : '' ?>>Male</option>
                            <option value="female" <?= old('gender') === 'female' ? 'selected' : '' ?>>Female</option>
                        </select>
                    </div>


                     <div class="col-md-6">
    <label class="form-label">
        Caste <span class="required-star">*</span>
    </label>

    <select name="caste_id" class="form-select" required>
        <option value="">Select Caste</option>

        <?php foreach ($castes as $caste): ?>
            <option value="<?= esc($caste['id']) ?>"
                <?= old('caste_id') == $caste['id'] ? 'selected' : '' ?>>
                <?= esc($caste['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</div>
                    

                    <div class="col-md-6">
                        <label class="form-label">
                            Date Of Birth <span class="required-star">*</span>
                        </label>

                        <input type="date"
       name="dob"
       class="form-control"
       value="<?= esc(old('dob') ?? '') ?>"
       required>

                    </div>
                    

                    

                    <div class="col-md-6">
                        <label class="form-label">
                            Mobile Number <span class="required-star">*</span>
                        </label>

                        <input type="tel"
                               name="mobile"
                               class="form-control"
                               placeholder="Enter mobile number"
                               value="<?= esc(old('mobile') ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Password <span class="required-star">*</span>
                        </label>

                        <input type="text"
                               name="password"
                               class="form-control"
                               placeholder="Enter Password"
                               value="<?= esc(old('password') ?? '') ?>"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">
                            Account Status <span class="required-star">*</span>
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="active" <?= old('status', 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                  

                </div>

                <hr class="form-divider">

                <div class="section-title">
                    <i class="fa-solid fa-images"></i>
                    User Images
                </div>

                <div class="upload-box">
                    <i class="fa-solid fa-cloud-arrow-up"></i>

                    <p>Upload up to 4 profile images.</p>

                    <input type="file"
                           name="images[]"
                           id="userImages"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp"
                           multiple>

                    <small class="form-hint">
                        JPG, JPEG, PNG or WEBP. Maximum 5 MB per image.
                    </small>

                    <div id="imagePreview" class="image-preview"></div>
                </div>

                <hr class="form-divider">

                <div class="section-title">
                    <i class="fa-solid fa-file-pdf"></i>
                    Biodata Document
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Upload Biodata <span class="required-star">*</span>
                    </label>

                    <input type="file"
                           name="biodata"
                           class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png,.webp"
                           required>

                    <small class="form-hint">
                        PDF, JPG, JPEG, PNG or WEBP. Maximum 10 MB.
                    </small>
                </div>

                <div class="form-actions">

                    <a href="<?= base_url('users') ?>" class="btn-cancel">
                        <i class="fa-solid fa-arrow-left me-1"></i>
                        Back to Users
                    </a>

                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-floppy-disk me-2"></i>
                        Save User
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

<script>
document.getElementById('userImages').addEventListener('change', function () {
    const files = Array.from(this.files);
    const preview = document.getElementById('imagePreview');

    preview.innerHTML = '';

    if (files.length > 4) {
        alert('You can upload a maximum of 4 images.');
        this.value = '';
        return;
    }

    for (const file of files) {
        if (file.size > 5 * 1024 * 1024) {
            alert('Each image must be 5 MB or smaller.');
            this.value = '';
            preview.innerHTML = '';
            return;
        }

        const image = document.createElement('img');
        image.className = 'image-preview-item';
        image.alt = 'Selected image preview';
        image.src = URL.createObjectURL(file);

        image.onload = function () {
            URL.revokeObjectURL(image.src);
        };

        preview.appendChild(image);
    }
});
</script>

<?= $this->include('layout/footer') ?>
