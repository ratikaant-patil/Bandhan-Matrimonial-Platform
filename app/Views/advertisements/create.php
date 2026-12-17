
<?= $this->include('layout/header') ?>

<style>
    .form-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(0,0,0,0.04);
        max-width: 750px;
    }

    .form-label {
        font-weight: 600;
        color: #40365a;
    }

    .submit-btn {
        background: #6636a0;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 9px;
    }

    .submit-btn:hover {
        background: #492575;
        color: white;
    }

    .image-preview {
        width: 100%;
        max-height: 250px;
        object-fit: contain;
        display: none;
        margin-top: 15px;
        border-radius: 10px;
        background: #f5f5ff;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold">Add Advertisement</h3>
        <p class="text-muted mb-0">Create a new advertisement.</p>
    </div>

    <a href="<?= base_url('advertisements') ?>" class="btn btn-outline-secondary">
        <i class="fa-solid fa-arrow-left me-2"></i> Back
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>
<?php endif; ?>

<div class="form-card">

    <form action="<?= base_url('advertisements/store') ?>"
          method="POST"
          enctype="multipart/form-data">

        <?= csrf_field() ?>

        <div class="mb-4">
            <label class="form-label">Advertisement Title</label>

            <input type="text"
                   name="title"
                   class="form-control"
                   placeholder="Enter advertisement title"
                   value="<?= old('title') ?>"
                   maxlength="255"
                   required>
        </div>

        <div class="mb-4">
            <label class="form-label">Advertisement Image</label>

            <input type="file"
                   name="image"
                   id="adImage"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.webp"
                   required>

            <small class="text-muted">
                JPG, PNG, WEBP. Maximum 5 MB.
            </small>

            <img id="imagePreview" class="image-preview" alt="Advertisement preview">
        </div>

        <div class="mb-4">
            <label class="form-label">Expiry Date & Time</label>

            <input type="datetime-local"
                   name="expiry_at"
                   id="expiryAt"
                   class="form-control"
                   min="<?= date('Y-m-d\TH:i') ?>"
                   required>

            <small class="text-muted">
                Advertisement will be automatically removed after expiry.
            </small>
        </div>

        <button type="submit" class="submit-btn w-100">
            <i class="fa-solid fa-plus me-2"></i>
            Save Advertisement
        </button>

    </form>

</div>

<script>
    document.getElementById('adImage').addEventListener('change', function() {

        const file = this.files[0];
        const preview = document.getElementById('imagePreview');

        if (!file) {
            preview.style.display = 'none';
            return;
        }

        const allowed = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowed.includes(file.type) || file.size > 5 * 1024 * 1024) {
            alert('Please select JPG, PNG or WEBP image below 5 MB.');
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    });
</script>

</main>
</div>
</body>
</html>
