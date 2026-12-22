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

        $casteModel = new \App\Models\CasteModel();

        return view('users/create', [
            'castes' => $casteModel
                ->where('status', '1')
                ->orderBy('name', 'ASC')
                ->findAll()
        ]);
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
        $expiryAt = date('Y-m-d H:i:s', strtotime('+15 days'));

        $casteId = $this->request->getPost('caste_id');
        $dob = $this->request->getPost('dob');
        $password = $this->request->getPost('password');

        // Basic validation
        if (
            !in_array($gender, ['male', 'female'], true) ||
            $name === '' ||
            $mobile === '' ||
            $password === '' ||
            empty($casteId) ||
            empty($dob) ||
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
                'gender'          => $gender,
                'caste_id'        => $casteId,
                'dob'             => $dob,
                'name'            => $name,
                'mobile'          => $mobile,
                'password'        => $password,
                'status'          => $status,
                'expiry_at'       => !empty($expiryAt)
                                        ? str_replace('T', ' ', $expiryAt)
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


        
  
public function toggleStatus($id)
{
    if (
        !session()->get('isLoggedIn') ||
        session()->get('role') !== 'admin'
    ) {
        return redirect()->to('/login');
    }

    $usersModel = new \App\Models\UsersModel();

    $user = $usersModel->find($id);

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    if ($user['status'] === 'active') {

        $newStatus = 'inactive';

        $updateData = [
            'status' => $newStatus
        ];

    } else {

        // Activate user for 15 days
        $expiryDate = date('Y-m-d H:i:s', strtotime('+15 days'));

        $updateData = [
            'status'    => 'active',
            'expiry_at' => $expiryDate
        ];
    }

    $usersModel->update($id, $updateData);

    return redirect()->back()->with(
        'success',
        $updateData['status'] === 'active'
            ? 'User activated successfully for 15 days.'
            : 'User deactivated successfully.'
    );
}


public function delete($id)
{
    if (
        !session()->get('isLoggedIn') ||
        session()->get('role') !== 'admin'
    ) {
        return redirect()->to('/login');
    }

    $usersModel = new UsersModel();
    $imagesModel = new UserImagesModel();
    $bioModel = new UserBioDataModel();

    $user = $usersModel->find($id);

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    $db = \Config\Database::connect();

    $directory = WRITEPATH . 'uploads/users/' . $id . '/';

    try {
        $db->transBegin();

        // Delete image records
        $imagesModel->where('user_id', $id)->delete();

        // Delete biodata records
        $bioModel->where('user_id', $id)->delete();

        // Delete user record
        $usersModel->delete($id);

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Database deletion failed.');
        }

        $db->transCommit();

        // Delete all uploaded files and subdirectories
        if (is_dir($directory)) {
            \CodeIgniter\Files\FileCollection::class; // No operation

            $deleteDirectory = function ($path) use (&$deleteDirectory) {
                if (!is_dir($path)) {
                    return;
                }

                foreach (array_diff(scandir($path), ['.', '..']) as $item) {
                    $itemPath = $path . DIRECTORY_SEPARATOR . $item;

                    if (is_dir($itemPath)) {
                        $deleteDirectory($itemPath);
                    } else {
                        unlink($itemPath);
                    }
                }

                rmdir($path);
            };

            $deleteDirectory($directory);
        }

        return redirect()->to('/users')
            ->with('success', 'User and all associated files deleted successfully.');

    } catch (\Throwable $e) {
        if ($db->transStatus() !== false) {
            $db->transRollback();
        }

        log_message('error', 'User deletion error: ' . $e->getMessage());

        return redirect()->back()
            ->with('error', 'Unable to delete user.');
    }
}




}
