<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'hero' => [
                'title' => 'Complete ERP Solution for Retail & Wholesale',
                'subtitle' => 'Streamline your business operations with our comprehensive inventory management system',
                'cta' => 'Start Managing Today'
            ],
            'features' => [
                [
                    'icon' => 'fas fa-boxes',
                    'title' => 'Inventory Management',
                    'description' => 'Track stock levels, manage categories, and automate reorder points with real-time updates.'
                ],
                [
                    'icon' => 'fas fa-barcode',
                    'title' => 'Barcode Scanner Support',
                    'description' => 'Quick item lookup and quantity updates using barcode scanning technology.'
                ],
                [
                    'icon' => 'fas fa-users',
                    'title' => 'Multi-User Roles',
                    'description' => 'Admin and manager roles with customizable permissions and access controls.'
                ],
                [
                    'icon' => 'fas fa-store',
                    'title' => 'Retail & Wholesale',
                    'description' => 'Handle both retail and wholesale operations with detailed customer management.'
                ],
                [
                    'icon' => 'fas fa-chart-line',
                    'title' => 'Real-time Reports',
                    'description' => 'Comprehensive analytics and reporting for informed business decisions.'
                ],
                [
                    'icon' => 'fas fa-percentage',
                    'title' => 'Flexible Discounts',
                    'description' => 'Apply custom discounts and promotions with flexible pricing strategies.'
                ]
            ],
            'benefits' => [
                'Streamlined inventory tracking',
                'Multi-branch management',
                'Real-time data synchronization',
                'Comprehensive customer logs',
                'Flexible discount system',
                'Barcode scanner integration'
            ]
        ];

        return view('welcome', compact('data'));
    }
}