
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Find Profiles</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .profile-card {
            cursor: pointer;
            transition: .2s;
        }

        .profile-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 5px 18px rgba(0,0,0,.12);
        }

        .profile-img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }
    </style>
</head>

<body class="bg-light">

<div class="container py-5">

    <h3 class="mb-4">Find Profiles</h3>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <form action="<?= site_url('api/action/search') ?>" method="get"
          class="card card-body mb-4">

        <div class="row g-3">

            <div class="col-md-5">
                <label class="form-label">Select Caste</label>

                <select name="caste_id" class="form-select" required>
                    <option value="">Select Caste</option>

                    <?php foreach ($castes as $caste): ?>
                        <option value="<?= esc($caste['id']) ?>"
                            <?= ($selectedCaste == $caste['id']) ? 'selected' : '' ?>>
                            <?= esc($caste['name']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-5">
                <label class="form-label">Select Gender</label>

                <select name="gender" class="form-select" required>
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

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </div>
    </form>

    <div class="row g-4">

        <?php if (!empty($users)): ?>

            <?php foreach ($users as $user): ?>

                <div class="col-md-3 col-sm-6">

                    <div class="card profile-card h-100"
                         onclick="window.location.href='<?= site_url('api/action/profile/' . $user['id']) ?>'">

                        <?php if ($user['image']): ?>

                            <img src="<?= esc($user['image']) ?>"
                                 class="profile-img"
                                 alt="Profile">

                        <?php else: ?>

                            <div class="profile-img bg-secondary text-white d-flex align-items-center justify-content-center">
                                No Image
                            </div>

                        <?php endif; ?>

                        <div class="card-body">

                            <h5><?= esc($user['name']) ?></h5>

                            <p class="mb-1">
                                <strong>DOB:</strong>
                                <?= esc($user['dob'] ?: 'Not provided') ?>
                            </p>

                            <p class="mb-0">
                                <strong>Caste:</strong>
                                <?= esc($user['caste_name'] ?? 'Not provided') ?>
                            </p>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php elseif ($selectedCaste && $selectedGender): ?>

            <div class="col-12">
                <div class="alert alert-info">
                    No matching profiles found.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
