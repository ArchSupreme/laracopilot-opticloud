<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $adminUsers = [
        [
            'email' => 'admin@retailerp.com',
            'password' => 'admin123',
            'name' => 'System Administrator',
            'role' => 'admin',
            'branch' => 'Main Branch'
        ],
        [
            'email' => 'manager@retailerp.com',
            'password' => 'manager123',
            'name' => 'Store Manager',
            'role' => 'manager',
            'branch' => 'Main Branch'
        ],
        [
            'email' => 'supervisor@retailerp.com',
            'password' => 'supervisor123',
            'name' => 'Inventory Supervisor',
            'role' => 'supervisor',
            'branch' => 'Warehouse'
        ]
    ];

    public function showLogin()
    {
        return view('admin.login', ['credentials' => $this->adminUsers]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->adminUsers as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->withErrors(['Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        return redirect()->route('admin.login');
    }
}