
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>User Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .gallery-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-light">

<?php
$user = $profile['user'];
$caste = $profile['caste'];
?>

<div class="container py-5">

    <a href="<?= site_url('api/action') ?>"
       class="btn btn-secondary mb-4">
        Back
    </a>

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">User Profile</h4>
        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>
                    <th>User ID</th>
                    <td><?= esc($user['id']) ?></td>
                </tr>

                <tr>
                    <th>Name</th>
                    <td><?= esc($user['name']) ?></td>
                </tr>

                <tr>
                    <th>Gender</th>
                    <td><?= esc($user['gender']) ?></td>
                </tr>

                <tr>
                    <th>DOB</th>
                    <td><?= esc($user['dob'] ?: 'Not provided') ?></td>
                </tr>

                <tr>
                    <th>Caste</th>
                    <td><?= esc($caste['name'] ?? 'Not provided') ?></td>
                </tr>

                <?php if ($isAdmin): ?>

                    <tr>
                        <th>Mobile</th>
                        <td><?= esc($user['mobile']) ?></td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td><?= esc($user['status']) ?></td>
                    </tr>

                    <tr>
                        <th>Expiry At</th>
                        <td><?= esc($user['expiry_at']) ?></td>
                    </tr>

                    <tr>
                        <th>Images Uploaded</th>
                        <td><?= esc($user['images_uploaded']) ?></td>
                    </tr>

                    <tr>
                        <th>Created At</th>
                        <td><?= esc($user['created_at']) ?></td>
                    </tr>

                    <tr>
                        <th>Updated At</th>
                        <td><?= esc($user['updated_at']) ?></td>
                    </tr>

                <?php endif; ?>

            </table>

        </div>
    </div>

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">User Images</h5>
        </div>

        <div class="card-body">

            <div class="row g-3">

                <?php if (!empty($profile['images'])): ?>

                    <?php foreach ($profile['images'] as $image): ?>

                        <div class="col-md-3 col-6">

                            <a href="<?= esc($image['url']) ?>" target="_blank">
                                <img src="<?= esc($image['url']) ?>"
                                     class="gallery-img"
                                     alt="User Image">
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No images uploaded.</p>

                <?php endif; ?>

            </div>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">Biodata</h5>
        </div>

        <div class="card-body">

            <?php if (!empty($profile['biodata'])): ?>

                <?php foreach ($profile['biodata'] as $file): ?>

                    <div class="mb-2">

                        <a href="<?= esc($file['url']) ?>">
                            <?= esc(basename($file['bio_data_name'])) ?>
                        </a>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No biodata uploaded.</p>

            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>
