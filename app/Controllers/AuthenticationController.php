<?php

namespace App\Controllers;

use App\Models\AdminModel;

class AuthenticationController extends BaseController
{
    public function login()
    {
        if ($this->request->getMethod() !== 'POST') {
            return view('authentication/login');
        }

        $isJson = str_contains(
            $this->request->getHeaderLine('Content-Type'),
            'application/json'
        ) || str_contains(
            $this->request->getHeaderLine('Accept'),
            'application/json'
        );

        $data = $isJson
            ? ($this->request->getJSON(true) ?? [])
            : $this->request->getPost();

        $mobile = trim($data['mobile'] ?? '');
        $password = $data['password'] ?? '';

        if (empty($mobile) || empty($password)) {
            return $this->loginResponse(
                $isJson, false, 'Email and password are required.', 400
            );
        }

        // Initialize Admin Model
        $adminModel = new AdminModel();

        // Fetch admin by email
        $admin = $adminModel
            ->where('mobile', $mobile)
            ->first();

        // Verify credentials
        if (!$admin || $password !== $admin['password']) {
            return $this->loginResponse(
                $isJson, false, 'Invalid email or password.', 401
            );
        }

        // Check expiry
        if (
            !empty($admin['expiry_at']) &&
            strtotime($admin['expiry_at']) <= time()
        ) {
            return $this->loginResponse(
                $isJson, false, 'Your account has expired.', 403
            );
        }

        // Start session
        $session = session();
        $session->regenerate();

        $session->set([
            'admin_id'    => $admin['id'],
            'role'        => 'admin',
            'isLoggedIn'  => true
        ]);

        unset($admin['password']);


       // Update expired users when admin logs in
$db = \Config\Database::connect();

$db->query("
    UPDATE users
    SET status = 'inactive'
    WHERE expiry_at IS NOT NULL
    AND expiry_at <= NOW()
    AND status = 'active'
");

        return $this->loginResponse(
            $isJson, true, 'Login successful.', 200, $admin
        );
    }

    private function loginResponse(
        $isJson,
        $success,
        $message,
        $status = 200,
        $data = null
    ) {
        if ($isJson) {
            return $this->response
                ->setStatusCode($status)
                ->setJSON([
                    'success' => $success,
                    'message' => $message,
                    'data' => $data
                ]);
        }

        if ($success) {
            return redirect()->to('/dashboard')
                ->with('success', $message);
        }

        return redirect()->back()
            ->withInput()
            ->with('error', $message);
    }

    public function logout()
{
    // Destroy admin session
    session()->remove([
        'admin_id',
        'isLoggedIn'
    ]);

    // Regenerate session ID
    session()->regenerate();

    return redirect()->to('/login')
        ->with('success', 'You have been logged out successfully.');
}
}


