<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UsersModel;

class UsersController extends BaseController
{
    // SIGNUP API
    public function signup()
    {
        $model = new UsersModel();

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $name = $data['name'] ?? '';
        $caste_id = $data['caste_id'] ?? '';
        $dob = $data['dob'] ?? '';
        $mobile = $data['mobile'] ?? '';
        $password = $data['password'] ?? '';

        if (!$name || !$mobile || !$password) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Name, mobile and password are required.'
            ]);
        }

        // Check existing mobile
        if ($model->where('mobile', $mobile)->first()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Mobile number already registered.'
            ]);
        }

        $model->insert([
            'name'     => $name,
            'caste_id' => $caste_id ,
            'dob' => $dob ,
            'mobile'   => $mobile,
            'password' => $password,
            'status'   => 'inactive'
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Signup successful! Please contact Admin for account activation.',
            'user_name' => $name
        ]);
    }


    // LOGIN API
    public function login()
    {
        $model = new UsersModel();

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        $mobile = $data['mobile'] ?? '';
        $password = $data['password'] ?? '';

        if (!$mobile || !$password) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Mobile and password are required.'
            ]);
        }

        $user = $model->where('mobile', $mobile)->first();

        if (!$user || $password != $user['password']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Invalid mobile number or password.'
            ]);
        }

        // Check activation status
        if ($user['status'] !== 'active') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Your account is inactive. Please contact Admin for activation.',
                'user_name' => $user['name']
            ]);
        }

        $session->set([
            'user_id'    => $user['id'],
            'role'        => 'user',
            'isLoggedIn'  => true
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Login successful.',
            'redirect' => 'home',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'mobile' => $user['mobile']
            ]
        ]);
    }




// UPDATE USER PROFILE API
public function updateProfile()
{
    $usersModel = new \App\Models\UsersModel();
    $imagesModel = new \App\Models\UserImagesModel();
    $bioModel = new \App\Models\UserBioDataModel();
    $casteModel = new \App\Models\CasteModel();

    $userId = $this->request->getPost('user_id');
    $casteId = $this->request->getPost('caste_id');
    $gender = strtolower(trim($this->request->getPost('gender') ?? ''));

    // Basic validation
    if (
        !is_numeric($userId) ||
        !is_numeric($casteId) ||
        !in_array($gender, ['male', 'female'], true)
    ) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Invalid user ID, caste ID or gender.'
        ]);
    }

    $userId = (int) $userId;
    $casteId = (int) $casteId;

    // Check user
    if (!$usersModel->find($userId)) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'User not found.'
        ]);
    }

    // Check caste
    $caste = $casteModel->where('status', 1)->find($casteId);

    if (!$caste) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Invalid caste.'
        ]);
    }

    // Get images
    $images = $this->request->getFileMultiple('images') ?? [];

    $images = array_values(array_filter(
        $images,
        fn($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
    ));

    // Images mandatory
    if (count($images) < 1) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'At least one image is required.'
        ]);
    }

    // Existing image count
    $existingCount = $imagesModel
        ->where('user_id', $userId)
        ->countAllResults();

    if ($existingCount + count($images) > 4) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Maximum 4 images are allowed.'
        ]);
    }

    // Biodata mandatory
    $biodata = $this->request->getFile('biodata');

    if (!$biodata || $biodata->getError() === UPLOAD_ERR_NO_FILE) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Biodata is required.'
        ]);
    }

    // Allowed image formats
    $allowedImages = ['image/jpeg', 'image/png', 'image/webp'];

    foreach ($images as $image) {

        if (
            !$image->isValid() ||
            !in_array($image->getMimeType(), $allowedImages, true) ||
            $image->getSize() > 5 * 1024 * 1024
        ) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Images must be JPG, PNG or WEBP and below 5 MB.'
            ]);
        }
    }

    // Allowed biodata formats
    $allowedBiodata = [
        'application/pdf',
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (
        !$biodata->isValid() ||
        !in_array($biodata->getMimeType(), $allowedBiodata, true) ||
        $biodata->getSize() > 10 * 1024 * 1024
    ) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Biodata must be PDF, JPG, PNG or WEBP and below 10 MB.'
        ]);
    }

    $basePath = WRITEPATH . 'uploads/users/' . $userId . '/';
    $imagePath = $basePath . 'images/';
    $bioPath = $basePath . 'biodata/';

    $movedFiles = [];
    $oldBioPath = null;

    $db = \Config\Database::connect();

    try {

        $db->transBegin();

        // Create directories
        foreach ([$imagePath, $bioPath] as $directory) {
            if (!is_dir($directory) &&
                !mkdir($directory, 0750, true) &&
                !is_dir($directory)) {
                throw new \RuntimeException('Unable to create directory.');
            }
        }

        // Update caste and gender
        if (!$usersModel->update($userId, [
            'caste_id' => $casteId,
            'gender' => $gender
        ])) {
            throw new \RuntimeException('Unable to update user.');
        }

        // Upload images
        foreach ($images as $image) {

            $newName = $image->getRandomName();
            $image->move($imagePath, $newName);

            $relativePath = 'uploads/users/' . $userId .
                '/images/' . $newName;

            $movedFiles[] = WRITEPATH . $relativePath;

            if (!$imagesModel->insert([
                'user_id' => $userId,
                'image_name' => $relativePath
            ])) {
                throw new \RuntimeException('Unable to save image.');
            }
        }

        // Update image count
        $totalImages = $existingCount + count($images);

        if (!$usersModel->update($userId, [
            'images_uploaded' => $totalImages
        ])) {
            throw new \RuntimeException('Unable to update image count.');
        }

        // Get old biodata
        $oldBio = $bioModel->where('user_id', $userId)->first();

        if ($oldBio) {
            $oldBioPath = WRITEPATH . $oldBio['bio_data_name'];

            $bioModel->where('user_id', $userId)->delete();
        }

        // Upload new biodata
        $bioName = $biodata->getRandomName();
        $biodata->move($bioPath, $bioName);

        $bioRelativePath = 'uploads/users/' . $userId .
            '/biodata/' . $bioName;

        $movedFiles[] = WRITEPATH . $bioRelativePath;

        if (!$bioModel->insert([
            'user_id' => $userId,
            'bio_data_name' => $bioRelativePath
        ])) {
            throw new \RuntimeException('Unable to save biodata.');
        }

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Database transaction failed.');
        }

        $db->transCommit();

        // Delete old biodata after successful commit
        if ($oldBioPath && is_file($oldBioPath)) {
            unlink($oldBioPath);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile updated successfully.',
            'data' => [
                'user_id' => $userId,
                'caste_id' => $casteId,
                'caste' => $caste['name'],
                'gender' => $gender,
                'images_uploaded' => $totalImages,
                'biodata_uploaded' => true
            ]
        ]);

    } catch (\Throwable $e) {

        $db->transRollback();

        foreach ($movedFiles as $file) {
            if (is_file($file)) {
                unlink($file);
            }
        }

        log_message('error', $e->getMessage());

        return $this->response->setStatusCode(500)->setJSON([
            'status' => false,
            'message' => 'Something went wrong while updating profile.'
        ]);
    }
}
















}