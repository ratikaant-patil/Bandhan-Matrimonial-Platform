<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UsersModel;
use App\Models\UserImagesModel;
use App\Models\UserBioDataModel;

class ProfileController extends BaseController
{
    protected $users;
    protected $images;
    protected $biodata;

    public function __construct()
    {
        $this->users = new UsersModel();
        $this->images = new UserImagesModel();
        $this->biodata = new UserBioDataModel();
    }

    // Get POST or JSON input
    private function input()
    {
        return $this->request->getJSON(true)
            ?? $this->request->getPost()
            ?? [];
    }

    // Check user and active status
    private function checkUser($userId)
    {
        $user = $this->users->find($userId);

        if (!$user) {
            return null;
        }

        if ($user['status'] !== 'active') {
            return null;
        }

        return $user;
    }


    // Create image upload directory
    private function imageDirectory($userId)
    {
        $basePath = WRITEPATH . 'uploads/users/' . $userId . '/';

        $imagePath = $basePath . 'images/';

        if (!is_dir($imagePath)) {
            mkdir($imagePath, 0755, true);
        }

        return $imagePath;
    }

    // Create biodata upload directory
    private function bioDirectory($userId)
    {
        $basePath = WRITEPATH . 'uploads/users/' . $userId . '/';

        $bioPath = $basePath . 'biodata/';

        if (!is_dir($bioPath)) {
            mkdir($bioPath, 0755, true);
        }

        return $bioPath;
    }


    private function error($message, $code = 400)
    {
        return $this->response
            ->setStatusCode($code)
            ->setJSON([
                'status' => false,
                'message' => $message
            ]);
    }

    // ==========================================
    // 1. GET COMPLETE PROFILE
    // ==========================================

    public function getProfile($userId)
    {
        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $images = $this->images
            ->where('user_id', $userId)
            ->findAll();

        $biodata = $this->biodata
            ->where('user_id', $userId)
            ->first();

        $imageData = [];

        foreach ($images as $image) {
            $imageData[] = [
                'id' => $image['id'],
                'image_name' => $image['image_name'],
                'url' => site_url(
                    'api/profile/image/' . $image['id']
                    . '?user_id=' . $userId
                )
            ];
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile fetched successfully.',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'mobile' => $user['mobile'],
                'gender' => $user['gender'],
                'images_uploaded' => count($images),
                'images' => $imageData,
                'biodata' => $biodata ? [
                    'id' => $biodata['id'],
                    'file_name' => $biodata['bio_data_name'],
                    'url' => site_url(
                        'api/profile/biodata?user_id=' . $userId
                    )
                ] : null
            ]
        ]);
    }

    // ==========================================
    // 2. UPDATE PROFILE
    // ==========================================

    public function updateProfile()
    {
        $data = $this->input();

        $userId = $data['user_id'] ?? null;

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $updateData = [];

        if (isset($data['name'])) {
            $name = trim($data['name']);

            if ($name === '') {
                return $this->error('Name cannot be empty.');
            }

            $updateData['name'] = $name;
        }

        if (isset($data['mobile'])) {
            $mobile = trim($data['mobile']);

            if ($mobile === '') {
                return $this->error('Mobile cannot be empty.');
            }

            $existing = $this->users
                ->where('mobile', $mobile)
                ->where('id !=', $userId)
                ->first();

            if ($existing) {
                return $this->error('Mobile number already registered.');
            }

            $updateData['mobile'] = $mobile;
        }

        if (isset($data['gender'])) {
            $gender = strtolower(trim($data['gender']));

            if (!in_array($gender, ['male', 'female', 'other'])) {
                return $this->error('Invalid gender.');
            }

            $updateData['gender'] = $gender;
        }

        if (isset($data['dob'])) {
            $dob = $data['dob'];

            $updateData['dob'] = $dob;
        }

        if (empty($updateData)) {
            return $this->error('Nothing to update.');
        }

        $this->users->update($userId, $updateData);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Profile updated successfully.'
        ]);
    }

    // ==========================================
    // 3. CHANGE PASSWORD
    // ==========================================

    public function changePassword()
    {
        $data = $this->input();

        $userId = $data['user_id'] ?? null;

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $oldPassword = $data['old_password'] ?? '';
        $newPassword = $data['new_password'] ?? '';

        if (!$oldPassword || !$newPassword) {
            return $this->error('Old password and new password are required.');
        }

        if ($oldPassword != $user['password']) {
            return $this->error('Old password is incorrect.');
        }

        if (strlen($newPassword) < 6) {
            return $this->error('Password must be at least 6 characters.');
        }

        $this->users->update($userId, [
            'password' => $newPassword, PASSWORD_DEFAULT
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Password changed successfully.'
        ]);
    }

    // ==========================================
    // 4. UPLOAD PROFILE IMAGES
    // ==========================================

    public function uploadImages()
    {
        $userId = $this->request->getPost('user_id');

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $files = $this->request->getFileMultiple('images');

        if (!$files) {
            return $this->error('Please select images.');
        }

        $existingImages = $this->images
            ->where('user_id', $userId)
            ->findAll();

        $currentCount = count($existingImages);
        $newCount = count($files);

        if (($currentCount + $newCount) > 4) {
            return $this->error(
                'Maximum 4 profile images are allowed. You currently have '
                . $currentCount . ' images.'
            );
        }

        $directory = $this->imageDirectory($userId);

        $uploaded = [];

        foreach ($files as $file) {

            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            if ($file->getSize() > 5 * 1024 * 1024) {
                continue;
            }

            if (!in_array($file->getMimeType(), [
                'image/jpeg',
                'image/png',
                'image/webp'
            ])) {
                continue;
            }

            $fileName = $file->getRandomName();

            if ($file->move($directory, $fileName)) {

                $imageId = $this->images->insert([
                    'user_id' => $userId,
                    'image_name' => $fileName
                ]);

                $uploaded[] = [
                    'id' => $imageId,
                    'image_name' => $fileName
                ];
            }
        }

        $totalImages = $this->images
            ->where('user_id', $userId)
            ->countAllResults();

        $this->users->update($userId, [
            'images_uploaded' => $totalImages
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Images uploaded successfully.',
            'uploaded_images' => $uploaded,
            'total_images' => $totalImages
        ]);
    }

    // ==========================================
    // 5. DELETE PROFILE IMAGE
    // ==========================================

    public function deleteImage($imageId)
    {
        $data = $this->input();

        $userId = $data['user_id']
            ?? $this->request->getGet('user_id');

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $image = $this->images
            ->where('id', $imageId)
            ->where('user_id', $userId)
            ->first();

        if (!$image) {
            return $this->error('Image not found.');
        }

        $path = $this->imageDirectory($userId) . $image['image_name'];

        if (is_file($path)) {
            unlink($path);
        }

        $this->images->delete($imageId);

        $totalImages = $this->images
            ->where('user_id', $userId)
            ->countAllResults();

        $this->users->update($userId, [
            'images_uploaded' => $totalImages
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Image deleted successfully.',
            'total_images' => $totalImages
        ]);
    }

    // ==========================================
    // 6. UPLOAD / REPLACE BIODATA PDF
    // ==========================================

    public function uploadBiodata()
    {
        $userId = $this->request->getPost('user_id');

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $file = $this->request->getFile('biodata');

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->error('Please select a valid biodata PDF.');
        }

        if ($file->getMimeType() !== 'application/pdf') {
            return $this->error('Only PDF biodata files are allowed.');
        }

        if ($file->getSize() > 10 * 1024 * 1024) {
            return $this->error('Maximum biodata file size is 10 MB.');
        }

        $directory = $this->imageDirectory($userId);

        $fileName = $file->getRandomName();

        if (!$file->move($directory, $fileName)) {
            return $this->error('Unable to upload biodata.');
        }

        $existing = $this->biodata
            ->where('user_id', $userId)
            ->first();

        if ($existing) {

            $oldPath = $directory . $existing['bio_data_name'];

            $this->biodata->update($existing['id'], [
                'bio_data_name' => $fileName
            ]);

            if (is_file($oldPath)) {
                unlink($oldPath);
            }

        } else {

            $this->biodata->insert([
                'user_id' => $userId,
                'bio_data_name' => $fileName
            ]);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Biodata uploaded successfully.',
            'file_name' => $fileName
        ]);
    }

    // ==========================================
    // 7. DELETE BIODATA
    // ==========================================

    public function deleteBiodata()
    {
        $data = $this->input();

        $userId = $data['user_id'] ?? null;

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $biodata = $this->biodata
            ->where('user_id', $userId)
            ->first();

        if (!$biodata) {
            return $this->error('Biodata not found.');
        }

        $path = $this->bioDirectory($userId)
            . $biodata['bio_data_name'];

        if (is_file($path)) {
            unlink($path);
        }

        $this->biodata->delete($biodata['id']);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Biodata deleted successfully.'
        ]);
    }

    // ==========================================
    // 8. VIEW / DOWNLOAD PROFILE IMAGE
    // ==========================================

    public function viewImage($imageId)
    {
        $userId = $this->request->getGet('user_id');

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $image = $this->images
            ->where('id', $imageId)
            ->where('user_id', $userId)
            ->first();

        if (!$image) {
            return $this->error('Image not found.', 404);
        }

        $path = $this->bioDirectory($userId)
            . $image['image_name'];

        if (!is_file($path)) {
            return $this->error('Image file not found.', 404);
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($path))
            ->setHeader('Content-Disposition', 'inline')
            ->setBody(file_get_contents($path));
    }

    // ==========================================
    // 9. VIEW / DOWNLOAD BIODATA
    // ==========================================

    public function viewBiodata()
    {
        $userId = $this->request->getGet('user_id');

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $biodata = $this->biodata
            ->where('user_id', $userId)
            ->first();

        if (!$biodata) {
            return $this->error('Biodata not found.', 404);
        }

        $path = $this->bioDirectory($userId)
            . $biodata['bio_data_name'];

        if (!is_file($path)) {
            return $this->error('Biodata file not found.', 404);
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader(
                'Content-Disposition',
                'inline; filename="biodata.pdf"'
            )
            ->setBody(file_get_contents($path));
    }

    // ==========================================
    // 10. DELETE ACCOUNT
    // ==========================================

    public function deleteAccount()
    {
        $data = $this->input();

        $userId = $data['user_id'] ?? null;

        $user = $this->checkUser($userId);

        if (!$user) {
            return $this->error('User not found or account inactive.', 403);
        }

        $directory = WRITEPATH . 'uploads/users/' . $userId . '/';

        // Delete associated database records
        $this->images->where('user_id', $userId)->delete();
        $this->biodata->where('user_id', $userId)->delete();
        $this->users->delete($userId);

        // Delete all uploaded files
        if (is_dir($directory)) {
            $files = glob($directory . '*');

            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            rmdir($directory);
        }

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Account deleted successfully.'
        ]);
    }
}
