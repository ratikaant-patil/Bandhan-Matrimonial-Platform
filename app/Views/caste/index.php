
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Castes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h3 class="mb-4">Manage Castes</h3>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Add Caste -->
    <div class="card mb-4">
        <div class="card-body">

            <form action="<?= base_url('caste/insert') ?>" method="post">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-9">
                        <input type="text"
                               name="name"
                               class="form-control"
                               placeholder="Enter Caste Name"
                               required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Add Caste
                        </button>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <!-- Caste List -->
    <div class="card">
        <div class="card-body">

            <h5 class="mb-3">Caste List</h5>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th width="80">ID</th>
                        <th>Caste Name</th>
                        <th width="120">Status</th>
                        <th width="120">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($castes)): ?>

                        <?php foreach ($castes as $caste): ?>
                            <tr>
                                <td><?= esc($caste['id']) ?></td>

                                <td><?= esc($caste['name']) ?></td>

                                <td>
                                    <?= $caste['status'] == 1 ? 'Active' : 'Inactive' ?>
                                </td>

                                <td>
                                    <form action="<?= base_url('caste/delete/' . $caste['id']) ?>"
                                          method="post"
                                          onsubmit="return confirm('Are you sure you want to delete this caste?')">

                                        <?= csrf_field() ?>

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center">No castes found.</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>
