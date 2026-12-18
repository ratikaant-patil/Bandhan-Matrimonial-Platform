<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\UsersModel;
use App\Models\UserImagesModel;
use App\Models\UserBioDataModel;

class ActionController extends BaseController
{
    protected $users;
    protected $images;
    protected $biodata;
    protected $db;

    public function __construct()
    {
        $this->users   = new UsersModel();
        $this->images  = new UserImagesModel();
        $this->biodata = new UserBioDataModel();
        $this->db      = \Config\Database::connect();
    }

    // Check whether request expects JSON
    private function isJsonRequest()
    {
        $contentType = $this->request->getHeaderLine('Content-Type');
        $accept      = $this->request->getHeaderLine('Accept');

        return stripos($contentType, 'application/json') !== false
            || stripos($accept, 'application/json') !== false;
    }

    // Get request data
    private function getInput()
    {
        return $this->request->getJSON(true)
            ?? $this->request->getPost()
            ?? [];
    }

    // Check admin
    private function isAdmin()
    {
        return session()->get('isLoggedIn') === true
            && session()->get('role') === 'admin'
            && session()->get('admin_id');
    }

    // Get current user ID
    private function getCurrentUserId($data = [])
    {
        if ($this->isAdmin()) {
            return null;
        }

        return session()->get('user_id')
            ?? ($data['user_id'] ?? null);
    }

    // Get active castes
    private function getCastes()
    {
        return $this->db->table('caste')
            ->where('status', 1)
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();
    }

    // SEARCH PAGE
    public function index()
    {
        $data = $this->getInput();

        $castes = $this->getCastes();

        if ($this->isJsonRequest()) {
            return $this->response->setJSON([
                'status' => true,
                'castes' => $castes
            ]);
        }

        return view('action/index', [
            'castes' => $castes,
            'users'  => [],
            'selectedCaste' => '',
            'selectedGender' => ''
        ]);
    }

    // SEARCH USERS BY CASTE AND GENDER
    public function search()
    {
        $data = $this->getInput();

        $casteId = $data['caste_id'] ?? $this->request->getGet('caste_id');
        $gender  = strtolower(trim(
            $data['gender'] ?? $this->request->getGet('gender') ?? ''
        ));

        if (!$casteId || !in_array($gender, ['male', 'female'])) {
            if ($this->isJsonRequest()) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => false,
                    'message' => 'Please provide caste_id and valid gender.'
                ]);
            }

            return redirect()->back()->with('error', 'Please select caste and gender.');
        }

        $currentUserId = $this->getCurrentUserId($data);

        $builder = $this->db->table('users u');

        $builder->select('u.id, u.name, u.gender, u.dob, u.caste_id');
        $builder->select('c.name AS caste_name');
        $builder->join('caste c', 'c.id = u.caste_id', 'left');

        $builder->where('u.caste_id', $casteId);
        $builder->where('LOWER(u.gender)', $gender);

        // Exclude logged-in user
        if ($currentUserId) {
            $builder->where('u.id !=', $currentUserId);
        }

        $builder->orderBy('u.id', 'DESC');

        $users = $builder->get()->getResultArray();

        // Attach first image of every user
        foreach ($users as &$user) {

            $image = $this->images
                ->where('user_id', $user['id'])
                ->first();

            $user['image'] = $image
                ? site_url('api/action/image/' . $image['id'])
                : null;
        }

        unset($user);

        if ($this->isJsonRequest()) {
            return $this->response->setJSON([
                'status' => true,
                'count' => count($users),
                'users' => $users
            ]);
        }

        return view('action/index', [
            'castes' => $this->getCastes(),
            'users' => $users,
            'selectedCaste' => $casteId,
            'selectedGender' => $gender
        ]);
    }

    // VIEW COMPLETE USER PROFILE
    public function profile($id)
    {
        $data = $this->getInput();

        $user = $this->users->find($id);

        if (!$user) {
            if ($this->isJsonRequest()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => false,
                    'message' => 'User not found.'
                ]);
            }

            return redirect()->to(site_url('api/action'));
        }

        $currentUserId = $this->getCurrentUserId($data);

        // Normal user cannot open own profile
        if (!$this->isAdmin() && $currentUserId
            && (int) $currentUserId === (int) $id) {

            if ($this->isJsonRequest()) {
                return $this->response->setStatusCode(403)->setJSON([
                    'status' => false,
                    'message' => 'You cannot view your own profile here.'
                ]);
            }

            return redirect()->to(site_url('api/action'));
        }

        // Fetch caste
        $caste = $this->db->table('caste')
            ->where('id', $user['caste_id'])
            ->get()
            ->getRowArray();

        // Fetch all images
        $images = $this->images
            ->where('user_id', $id)
            ->findAll();

        foreach ($images as &$image) {
            $image['url'] = site_url('api/action/image/' . $image['id']);
        }

        unset($image);

        // Fetch biodata
        $biodata = $this->biodata
            ->where('user_id', $id)
            ->findAll();

        foreach ($biodata as &$file) {
            $file['url'] = site_url('api/action/biodata/' . $file['id']);
        }

        unset($file);

        // Never expose passwords
        unset($user['password']);

        $profile = [
            'user' => $user,
            'caste' => $caste,
            'images' => $images,
            'biodata' => $biodata
        ];

        if ($this->isJsonRequest()) {
            return $this->response->setJSON([
                'status' => true,
                'profile' => $profile
            ]);
        }

        return view('action/profile', [
            'profile' => $profile,
            'isAdmin' => (bool) $this->isAdmin()
        ]);
    }

    // DISPLAY USER IMAGE
    public function image($id)
    {
        $image = $this->images->find($id);

        if (!$image) {
            return $this->response->setStatusCode(404);
        }

        $fileName = basename($image['image_name']);

        $path = WRITEPATH . 'uploads/users/'
            . $image['user_id'] . '/images/' . $fileName;

        if (!is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        $mime = mime_content_type($path);

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'public, max-age=86400')
            ->setBody(file_get_contents($path));
    }

    // DOWNLOAD USER BIODATA
    public function biodata($id)
    {
        $file = $this->biodata->find($id);

        if (!$file) {
            return $this->response->setStatusCode(404);
        }

        $fileName = basename($file['bio_data_name']);

        $path = WRITEPATH . 'uploads/users/'
            . $file['user_id'] . '/biodata/' . $fileName;

        if (!is_file($path)) {
            return $this->response->setStatusCode(404);
        }

        return $this->response->download($path, null);
    }
}
