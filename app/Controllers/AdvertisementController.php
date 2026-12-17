<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdvertisementModel;

class AdvertisementController extends BaseController
{
    private function checkAdmin()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Please login first.');
        }

        return null;
    }

    // Delete expired advertisements and their image files
    private function removeExpiredAds()
    {
        $model = new AdvertisementModel();

        $expiredAds = $model
            ->where('expiry_at <=', date('Y-m-d H:i:s'))
            ->findAll();

        foreach ($expiredAds as $ad) {

            $filePath = WRITEPATH . $ad['image'];

            if (is_file($filePath)) {
                unlink($filePath);
            }

            $model->delete($ad['id']);
        }
    }

    // Advertisement listing
    public function index()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $this->removeExpiredAds();

        $model = new AdvertisementModel();

        $data = [
            'advertisements' => $model
                ->orderBy('id', 'DESC')
                ->findAll(),

            'pageTitle' => 'Advertisements',
            'activeMenu' => 'advertisements'
        ];

        return view('advertisements/index', $data);
    }

    // Add advertisement page
    public function create()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        return view('advertisements/create', [
            'pageTitle' => 'Add Advertisement',
            'activeMenu' => 'advertisements'
        ]);
    }

    // Store advertisement
    public function store()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $title = trim($this->request->getPost('title') ?? '');
        $expiryAt = $this->request->getPost('expiry_at');

        $image = $this->request->getFile('image');

        // Validate title
        if ($title === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please enter advertisement title.');
        }

        // Validate expiry date
        $expiryTimestamp = $expiryAt
            ? strtotime($expiryAt)
            : false;

        if (
            !$expiryTimestamp ||
            date('Y-m-d H:i:s', $expiryTimestamp) <= date('Y-m-d H:i:s')
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please select a future expiry date.');
        }

        // Validate image
        if (!$image || !$image->isValid()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Please upload a valid image.');
        }

        $allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!in_array($image->getMimeType(), $allowedTypes, true)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Only JPG, PNG and WEBP images are allowed.');
        }

        // Maximum 5 MB
        if ($image->getSize() > 5 * 1024 * 1024) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Image size must be below 5 MB.');
        }

        $directory = WRITEPATH . 'uploads/advertisements/';

        if (!is_dir($directory)) {
            mkdir($directory, 0750, true);
        }

        $newName = $image->getRandomName();

        try {

            $image->move($directory, $newName);

            $relativePath = 'uploads/advertisements/' . $newName;

            $model = new AdvertisementModel();

            $inserted = $model->insert([
                'title' => $title,
                'image' => $relativePath,
                'expiry_at' => date(
                    'Y-m-d H:i:s',
                    $expiryTimestamp
                )
            ]);

            if (!$inserted) {
                throw new \RuntimeException('Unable to save advertisement.');
            }

            return redirect()->to('/advertisements')
                ->with('success', 'Advertisement added successfully!');

        } catch (\Throwable $e) {

            $uploadedPath = $directory . $newName;

            if (is_file($uploadedPath)) {
                unlink($uploadedPath);
            }

            log_message('error', $e->getMessage());

            return redirect()->back()
                ->withInput()
                ->with('error', 'Unable to add advertisement.');
        }
    }

    // Manually delete advertisement
    public function delete($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $model = new AdvertisementModel();

        $ad = $model->find($id);

        if (!$ad) {
            return redirect()->to('/advertisements')
                ->with('error', 'Advertisement not found.');
        }

        $db = \Config\Database::connect();

        $db->transBegin();

        if (!$model->delete($id) || $db->transStatus() === false) {
            $db->transRollback();

            return redirect()->to('/advertisements')
                ->with('error', 'Unable to delete advertisement.');
        }

        $db->transCommit();

        $filePath = WRITEPATH . $ad['image'];

        if (is_file($filePath)) {
            unlink($filePath);
        }

        return redirect()->to('/advertisements')
            ->with('success', 'Advertisement deleted successfully.');
    }


    public function image($id)
{
    if (!session()->get('isLoggedIn')) {
        return $this->response->setStatusCode(403);
    }

    $model = new AdvertisementModel();
    $ad = $model->find($id);

    if (!$ad || strtotime($ad['expiry_at']) <= time()) {
        return $this->response->setStatusCode(404);
    }

    $path = WRITEPATH . $ad['image'];

    if (!is_file($path)) {
        return $this->response->setStatusCode(404);
    }

    return $this->response
        ->setHeader('X-Content-Type-Options', 'nosniff')
        ->setHeader('Content-Type', mime_content_type($path))
        ->setHeader('Cache-Control', 'private, no-store')
        ->setBody(file_get_contents($path));
}



}
