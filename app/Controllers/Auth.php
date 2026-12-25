<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    // Display Login Page
    public function login()
    {
        helper('cookie');

        // Check Remember Me cookie
        $rememberCookie = get_cookie('remember_token');

        if ($rememberCookie) {
            $parts = explode(':', $rememberCookie, 2);

            if (count($parts) === 2) {
                [$userId, $token] = $parts;

                $userModel = new UserModel();
                $user = $userModel->find($userId);

                if (
                    $user &&
                    !empty($user['remember_token']) &&
                    hash_equals(
                        $user['remember_token'],
                        hash('sha256', $token)
                    )
                ) {
                    session()->regenerate(true);

                    session()->set([
                        'user_id'    => $user['id'],
                        'full_name'  => $user['full_name'],
                        'role'       => $user['role'],
                        'isLoggedIn' => true
                    ]);

                    if ($user['role'] === 'admin') {
                        return redirect()->to('/admin/customers');
                    }

                    return redirect()->to('/');
                }
            }

            delete_cookie('remember_token');
        }

        return view('auth/login');
    }

    // Process Login
    public function loginProcess()
    {
        helper('cookie');

        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Find user by email
        $user = $userModel->where('email', $email)->first();

        // Verify email and password
        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }

        // Regenerate session ID
        session()->regenerate(true);

        // Store user information in session
        session()->set([
            'user_id'    => $user['id'],
            'full_name'  => $user['full_name'],
            'role'       => $user['role'],
            'isLoggedIn' => true
        ]);

        // Remember Me
        if ($this->request->getPost('remember_me') === '1') {

            $token = bin2hex(random_bytes(32));
            $hashedToken = hash('sha256', $token);

            $userModel->update($user['id'], [
                'remember_token' => $hashedToken
            ]);

            set_cookie(
                'remember_token',
                $user['id'] . ':' . $token,
                2592000,
                '',
                '/',
                '',
                $this->request->isSecure(),
                true,
                'Lax'
            );

        } else {
            $userModel->update($user['id'], [
                'remember_token' => null
            ]);

            delete_cookie('remember_token');
        }

        // Redirect based on user role
        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/customers');
        }

        return redirect()->to('/');
    }

    // Logout
    public function logout()
    {
        helper('cookie');

        $userId = session()->get('user_id');

        if ($userId) {
            $userModel = new UserModel();

            $userModel->update($userId, [
                'remember_token' => null
            ]);
        }

        delete_cookie('remember_token');

        session()->destroy();

        return redirect()->to('/login');
    }
}