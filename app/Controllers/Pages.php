<?php

namespace App\Controllers;

class Pages extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();$data = [
            'title'    => 'Home — Paw & Tuft',
            'packages' => $db->table('packages')->get()->getResultArray(),
        ];

        return view('pages/home_view', $data);
    }

    public function about()
    {
        return view('pages/about_view', [
            'title' => 'About Us — Paw & Tuft',
        ]);
    }

    public function directory()
    {
        $db = \Config\Database::connect();
        $items =$db->table('facilities_instructors')->get()->getResultArray();

        $data = [
            'title'       => 'Directory — Paw & Tuft',
            'packages'    => $db->table('packages')->get()->getResultArray(),
            'facilities'  => array_filter($items, fn($i) =>$i['type'] === 'facility'),
            'instructors' => array_filter($items, fn($i) =>$i['type'] === 'instructor'),
            'pets'        => array_filter($items, fn($i) =>$i['type'] === 'pet'),
        ];

        return view('pages/directory_view', $data);
    }

    public function policy()
    {
        return view('pages/policy_view', [
            'title' => 'Policies — Paw & Tuft',
        ]);
    }
}