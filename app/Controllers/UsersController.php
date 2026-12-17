<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsersModel;
use App\Models\UserImagesModel;
use App\Models\UserBioDataModel;

class UsersController extends BaseController
{   

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $usersModel = new \App\Models\UsersModel();

         $data = [
            'users' => $usersModel
            ->orderBy('id', 'DESC')
            ->findAll(),

            'pageTitle' => 'users',
            'activeMenu' => 'users',
        ];

        return view('users/index', $data);
    }


    public function create()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('users/create');
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Get form data
        $gender = $this->request->getPost('gender');
        $name = trim($this->request->getPost('name') ?? '');
        $mobile = trim($this->request->getPost('mobile') ?? '');
        $status = $this->request->getPost('status');
        $expiryAt = $this->request->getPost('expiry_at');

        // Basic validation
        if (
            !in_array($gender, ['male', 'female'], true) ||
            $name === '' ||
            $mobile === '' ||
            !in_array($status, ['active', 'inactive'], true)
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter valid user details.');
        }

        // Get uploaded images
        $images = $this->request->getFileMultiple('images') ?? [];

        // Remove empty upload fields
        $images = array_values(array_filter(
            $images,
            fn($file) => $file->getError() !== UPLOAD_ERR_NO_FILE
        ));

        // Maximum 4 images
        if (count($images) > 4) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Maximum 4 images are allowed.');
        }

        // Biodata upload
        $biodata = $this->request->getFile('biodata');

        if (!$biodata || $biodata->getError() === UPLOAD_ERR_NO_FILE) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please upload user biodata.');
        }

        // Allowed image MIME types
        $allowedImages = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        // Validate user images
        foreach ($images as $image) {

            if (!$image->isValid()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'One of the uploaded images is invalid.');
            }

            if (!in_array($image->getMimeType(), $allowedImages, true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Only JPG, PNG and WEBP images are allowed.');
            }

            // Maximum 5 MB per image
            if ($image->getSize() > 5 * 1024 * 1024) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Each image must be below 5 MB.');
            }
        }

        // Allowed biodata formats
        $allowedBiodata = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!$biodata->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid biodata file.');
        }

        if (!in_array($biodata->getMimeType(), $allowedBiodata, true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Biodata must be PDF, JPG, PNG or WEBP.');
        }

        // Maximum 10 MB biodata
        if ($biodata->getSize() > 10 * 1024 * 1024) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Biodata must be below 10 MB.');
        }

        // Initialize models
        $usersModel = new UsersModel();
        $imagesModel = new UserImagesModel();
        $bioModel = new UserBioDataModel();

        $db = \Config\Database::connect();

        $movedFiles = [];

        try {

            $db->transBegin();

            // Insert user
            $userId = $usersModel->insert([
                'gender' => $gender,
                'name' => $name,
                'mobile' => $mobile,
                'status' => $status,
                'expiry_at' => !empty($expiryAt)
                    ? $expiryAt
                    : null,
                'images_uploaded' => count($images)
            ]);

            if (!$userId) {
                throw new \RuntimeException('Unable to create user.');
            }

            // Create upload directories
            $basePath = WRITEPATH . 'uploads/users/' . $userId . '/';

            $imagePath = $basePath . 'images/';
            $bioPath = $basePath . 'biodata/';

            foreach ([$imagePath, $bioPath] as $directory) {
                if (!is_dir($directory) &&
                    !mkdir($directory, 0750, true) &&
                    !is_dir($directory)) {
                    throw new \RuntimeException('Unable to create upload directory.');
                }
            }

            // Upload user images
            foreach ($images as $image) {

                $newName = $image->getRandomName();

                $image->move($imagePath, $newName);

                $relativePath = 'uploads/users/' . $userId .
                    '/images/' . $newName;

                $movedFiles[] = WRITEPATH . $relativePath;

                $imagesModel->insert([
                    'user_id' => $userId,
                    'image_name' => $relativePath
                ]);

                if ($db->transStatus() === false) {
                    throw new \RuntimeException('Unable to save user image.');
                }
            }

            // Upload biodata
            $bioName = $biodata->getRandomName();

            $biodata->move($bioPath, $bioName);

            $bioRelativePath = 'uploads/users/' . $userId .
                '/biodata/' . $bioName;

            $movedFiles[] = WRITEPATH . $bioRelativePath;

            $bioModel->insert([
                'user_id' => $userId,
                'bio_data_name' => $bioRelativePath
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Unable to save biodata.');
            }

            // Commit transaction
            $db->transCommit();

            return redirect()->to('/users/create')
                ->with('success', 'User created successfully!');

        } catch (\Throwable $e) {

            // Rollback database
            $db->transRollback();

            // Remove uploaded files if something failed
            foreach ($movedFiles as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            log_message('error', $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Something went wrong while creating user.');
        }
    }
}
