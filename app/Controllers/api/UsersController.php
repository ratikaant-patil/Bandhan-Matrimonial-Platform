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
}