<?php

namespace App\Controllers;

class Customer extends BaseController
{
    public function profile()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Please log in to view your profile.');
        }

        $db = \Config\Database::connect();
        $user = $db->table('users')
                   ->where('user_id', session()->get('user_id'))
                   ->get()
                   ->getRowArray();

        if (!$user) {
            return redirect()->to('/login');
        }

        return view('customer/profile_view', [
            'title' => 'My Profile — Paw & Tuft',
            'user'  => $user,
        ]);
    }

    public function editProfile()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login')->with('error', 'Please log in first.');
        }

        $db = \Config\Database::connect();
        $user = $db->table('users')
                   ->where('user_id', session()->get('user_id'))
                   ->get()
                   ->getRowArray();

        return view('customer/edit_profile_view', [
            'title' => 'Edit Profile — Paw & Tuft',
            'user'  => $user,
        ]);
    }

    public function updateProfile()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $rules = [
            'full_name' => 'required|min_length[2]|max_length[100]',
            'phone'     => 'permit_empty|max_length[20]',
            'address'   => 'permit_empty|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->table('users')
           ->where('user_id', session()->get('user_id'))
           ->update([
               'full_name' => $this->request->getPost('full_name'),
               'phone'     => $this->request->getPost('phone'),
               'address'   => $this->request->getPost('address'),
           ]);

        session()->set('full_name', $this->request->getPost('full_name'));

        return redirect()->to('/profile')->with('success', 'Your profile has been updated!');
    }
}