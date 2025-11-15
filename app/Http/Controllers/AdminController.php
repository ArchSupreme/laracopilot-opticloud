<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'stats' => [
                ['title' => 'Total Products', 'value' => '2,847', 'change' => '+12%', 'icon' => 'fas fa-boxes'],
                ['title' => 'Total Orders', 'value' => '1,234', 'change' => '+8%', 'icon' => 'fas fa-shopping-cart'],
                ['title' => 'Revenue', 'value' => '$45,678', 'change' => '+15%', 'icon' => 'fas fa-dollar-sign'],
                ['title' => 'Customers', 'value' => '567', 'change' => '+5%', 'icon' => 'fas fa-users']
            ],
            'recent_orders' => [
                ['id' => 'ORD-001', 'customer' => 'ABC Store', 'amount' => '$1,250', 'status' => 'Completed', 'type' => 'Wholesale'],
                ['id' => 'ORD-002', 'customer' => 'John Doe', 'amount' => '$89', 'status' => 'Processing', 'type' => 'Retail'],
                ['id' => 'ORD-003', 'customer' => 'XYZ Corp', 'amount' => '$3,450', 'status' => 'Pending', 'type' => 'Wholesale']
            ],
            'low_stock' => [
                ['name' => 'iPhone 13 Pro', 'sku' => 'IP13P-128', 'stock' => 5, 'min_stock' => 10],
                ['name' => 'Samsung Galaxy S22', 'sku' => 'SGS22-256', 'stock' => 3, 'min_stock' => 8],
                ['name' => 'MacBook Air M2', 'sku' => 'MBA-M2-512', 'stock' => 2, 'min_stock' => 5]
            ]
        ];

        return view('admin.dashboard', compact('data'));
    }

    public function inventory()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'products' => [
                ['id' => 1, 'name' => 'iPhone 13 Pro', 'sku' => 'IP13P-128', 'category' => 'Smartphones', 'stock' => 25, 'price' => '$999', 'status' => 'Active'],
                ['id' => 2, 'name' => 'Samsung Galaxy S22', 'sku' => 'SGS22-256', 'category' => 'Smartphones', 'stock' => 18, 'price' => '$799', 'status' => 'Active'],
                ['id' => 3, 'name' => 'MacBook Air M2', 'sku' => 'MBA-M2-512', 'category' => 'Laptops', 'stock' => 12, 'price' => '$1,199', 'status' => 'Active'],
                ['id' => 4, 'name' => 'iPad Pro 11"', 'sku' => 'IPP11-256', 'category' => 'Tablets', 'stock' => 8, 'price' => '$799', 'status' => 'Low Stock'],
                ['id' => 5, 'name' => 'AirPods Pro', 'sku' => 'APP-GEN2', 'category' => 'Audio', 'stock' => 45, 'price' => '$249', 'status' => 'Active']
            ],
            'categories' => ['All', 'Smartphones', 'Laptops', 'Tablets', 'Audio', 'Accessories']
        ];

        return view('admin.inventory', compact('data'));
    }

    public function orders()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'orders' => [
                ['id' => 'ORD-001', 'customer' => 'ABC Electronics Store', 'date' => '2024-01-15', 'total' => '$2,450', 'status' => 'Completed', 'type' => 'Wholesale', 'items' => 12],
                ['id' => 'ORD-002', 'customer' => 'John Smith', 'date' => '2024-01-15', 'total' => '$1,299', 'status' => 'Processing', 'type' => 'Retail', 'items' => 2],
                ['id' => 'ORD-003', 'customer' => 'Tech Solutions Inc', 'date' => '2024-01-14', 'total' => '$5,670', 'status' => 'Shipped', 'type' => 'Wholesale', 'items' => 25],
                ['id' => 'ORD-004', 'customer' => 'Sarah Johnson', 'date' => '2024-01-14', 'total' => '$899', 'status' => 'Pending', 'type' => 'Retail', 'items' => 1],
                ['id' => 'ORD-005', 'customer' => 'Mobile World Chain', 'date' => '2024-01-13', 'total' => '$8,950', 'status' => 'Delivered', 'type' => 'Wholesale', 'items' => 35]
            ]
        ];

        return view('admin.orders', compact('data'));
    }

    public function customers()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'customers' => [
                ['id' => 1, 'name' => 'ABC Electronics Store', 'type' => 'Wholesale', 'email' => 'orders@abcelectronics.com', 'phone' => '+1-555-0123', 'orders' => 45, 'total_spent' => '$125,450'],
                ['id' => 2, 'name' => 'John Smith', 'type' => 'Retail', 'email' => 'john.smith@email.com', 'phone' => '+1-555-0124', 'orders' => 8, 'total_spent' => '$3,250'],
                ['id' => 3, 'name' => 'Tech Solutions Inc', 'type' => 'Wholesale', 'email' => 'procurement@techsolutions.com', 'phone' => '+1-555-0125', 'orders' => 32, 'total_spent' => '$89,670'],
                ['id' => 4, 'name' => 'Sarah Johnson', 'type' => 'Retail', 'email' => 'sarah.j@email.com', 'phone' => '+1-555-0126', 'orders' => 12, 'total_spent' => '$5,890'],
                ['id' => 5, 'name' => 'Mobile World Chain', 'type' => 'Wholesale', 'email' => 'buyers@mobileworld.com', 'phone' => '+1-555-0127', 'orders' => 78, 'total_spent' => '$245,780']
            ]
        ];

        return view('admin.customers', compact('data'));
    }

    public function suppliers()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'suppliers' => [
                ['id' => 1, 'name' => 'Apple Inc', 'contact' => 'sales@apple.com', 'phone' => '+1-800-APL-CARE', 'products' => 45, 'status' => 'Active'],
                ['id' => 2, 'name' => 'Samsung Electronics', 'contact' => 'b2b@samsung.com', 'phone' => '+1-800-SAM-SUNG', 'products' => 38, 'status' => 'Active'],
                ['id' => 3, 'name' => 'Microsoft Corporation', 'contact' => 'partners@microsoft.com', 'phone' => '+1-800-MSF-TCARE', 'products' => 22, 'status' => 'Active'],
                ['id' => 4, 'name' => 'Sony Electronics', 'contact' => 'wholesale@sony.com', 'phone' => '+1-800-SON-YUSA', 'products' => 15, 'status' => 'Inactive']
            ]
        ];

        return view('admin.suppliers', compact('data'));
    }

    public function categories()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'categories' => [
                ['id' => 1, 'name' => 'Electronics', 'parent' => null, 'products' => 156, 'subcategories' => ['Smartphones', 'Laptops', 'Tablets']],
                ['id' => 2, 'name' => 'Smartphones', 'parent' => 'Electronics', 'products' => 45, 'subcategories' => ['iOS', 'Android']],
                ['id' => 3, 'name' => 'Laptops', 'parent' => 'Electronics', 'products' => 32, 'subcategories' => ['Gaming', 'Business', 'Ultrabooks']],
                ['id' => 4, 'name' => 'Accessories', 'parent' => null, 'products' => 89, 'subcategories' => ['Cases', 'Chargers', 'Audio']]
            ]
        ];

        return view('admin.categories', compact('data'));
    }

    public function users()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'users' => [
                ['id' => 1, 'name' => 'System Administrator', 'email' => 'admin@retailerp.com', 'role' => 'Admin', 'branch' => 'Main Branch', 'status' => 'Active', 'last_login' => '2024-01-15 09:30'],
                ['id' => 2, 'name' => 'Store Manager', 'email' => 'manager@retailerp.com', 'role' => 'Manager', 'branch' => 'Main Branch', 'status' => 'Active', 'last_login' => '2024-01-15 08:45'],
                ['id' => 3, 'name' => 'Inventory Supervisor', 'email' => 'supervisor@retailerp.com', 'role' => 'Supervisor', 'branch' => 'Warehouse', 'status' => 'Active', 'last_login' => '2024-01-14 16:20'],
                ['id' => 4, 'name' => 'Sales Associate', 'email' => 'sales@retailerp.com', 'role' => 'Staff', 'branch' => 'Store Front', 'status' => 'Inactive', 'last_login' => '2024-01-10 14:15']
            ]
        ];

        return view('admin.users', compact('data'));
    }

    public function branches()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'branches' => [
                ['id' => 1, 'name' => 'Main Branch', 'address' => '123 Business Ave, City Center', 'manager' => 'John Manager', 'phone' => '+1-555-0100', 'status' => 'Active', 'staff' => 12],
                ['id' => 2, 'name' => 'Warehouse', 'address' => '456 Industrial Blvd, Warehouse District', 'manager' => 'Sarah Supervisor', 'phone' => '+1-555-0101', 'status' => 'Active', 'staff' => 8],
                ['id' => 3, 'name' => 'Store Front', 'address' => '789 Shopping Mall, Retail Plaza', 'manager' => 'Mike Sales', 'phone' => '+1-555-0102', 'status' => 'Active', 'staff' => 6],
                ['id' => 4, 'name' => 'Online Division', 'address' => '321 Digital Hub, Tech Park', 'manager' => 'Lisa Digital', 'phone' => '+1-555-0103', 'status' => 'Active', 'staff' => 4]
            ]
        ];

        return view('admin.branches', compact('data'));
    }

    public function reports()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'sales_data' => [
                'daily' => ['Mon' => 1250, 'Tue' => 1890, 'Wed' => 2100, 'Thu' => 1750, 'Fri' => 2400, 'Sat' => 3200, 'Sun' => 1600],
                'monthly' => ['Jan' => 45000, 'Feb' => 52000, 'Mar' => 48000, 'Apr' => 61000, 'May' => 58000, 'Jun' => 67000]
            ],
            'top_products' => [
                ['name' => 'iPhone 13 Pro', 'sales' => 145, 'revenue' => '$144,855'],
                ['name' => 'Samsung Galaxy S22', 'sales' => 132, 'revenue' => '$105,468'],
                ['name' => 'MacBook Air M2', 'sales' => 89, 'revenue' => '$106,711'],
                ['name' => 'iPad Pro 11"', 'sales' => 76, 'revenue' => '$60,724']
            ],
            'inventory_summary' => [
                'total_products' => 2847,
                'low_stock_items' => 23,
                'out_of_stock' => 5,
                'total_value' => '$1,245,670'
            ]
        ];

        return view('admin.reports', compact('data'));
    }

    public function settings()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'company_info' => [
                'name' => 'RetailERP Solutions',
                'address' => '123 Business Avenue, City Center',
                'phone' => '+1-555-0100',
                'email' => 'info@retailerp.com',
                'tax_id' => 'TAX123456789'
            ],
            'system_settings' => [
                'currency' => 'USD',
                'timezone' => 'America/New_York',
                'low_stock_threshold' => 10,
                'backup_frequency' => 'Daily',
                'auto_reorder' => 'Enabled'
            ]
        ];

        return view('admin.settings', compact('data'));
    }

    public function barcode()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'recent_scans' => [
                ['sku' => 'IP13P-128', 'name' => 'iPhone 13 Pro', 'action' => 'Stock Update', 'quantity' => '+5', 'time' => '10:30 AM'],
                ['sku' => 'SGS22-256', 'name' => 'Samsung Galaxy S22', 'action' => 'Sale', 'quantity' => '-1', 'time' => '10:25 AM'],
                ['sku' => 'MBA-M2-512', 'name' => 'MacBook Air M2', 'action' => 'Stock Check', 'quantity' => '12', 'time' => '10:20 AM']
            ]
        ];

        return view('admin.barcode', compact('data'));
    }

    public function wholesale()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'wholesale_customers' => [
                ['id' => 1, 'name' => 'ABC Electronics Store', 'orders' => 45, 'total_spent' => '$125,450', 'discount_tier' => 'Gold', 'credit_limit' => '$50,000'],
                ['id' => 2, 'name' => 'Tech Solutions Inc', 'orders' => 32, 'total_spent' => '$89,670', 'discount_tier' => 'Silver', 'credit_limit' => '$30,000'],
                ['id' => 3, 'name' => 'Mobile World Chain', 'orders' => 78, 'total_spent' => '$245,780', 'discount_tier' => 'Platinum', 'credit_limit' => '$100,000']
            ],
            'pricing_tiers' => [
                ['tier' => 'Bronze', 'min_order' => '$1,000', 'discount' => '5%', 'customers' => 12],
                ['tier' => 'Silver', 'min_order' => '$5,000', 'discount' => '10%', 'customers' => 8],
                ['tier' => 'Gold', 'min_order' => '$10,000', 'discount' => '15%', 'customers' => 5],
                ['tier' => 'Platinum', 'min_order' => '$25,000', 'discount' => '20%', 'customers' => 3]
            ]
        ];

        return view('admin.wholesale', compact('data'));
    }

    public function discounts()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'active_discounts' => [
                ['id' => 1, 'name' => 'New Year Sale', 'type' => 'Percentage', 'value' => '20%', 'products' => 'Electronics', 'valid_until' => '2024-01-31'],
                ['id' => 2, 'name' => 'Bulk Purchase', 'type' => 'Fixed Amount', 'value' => '$100', 'products' => 'Order > $1000', 'valid_until' => '2024-12-31'],
                ['id' => 3, 'name' => 'Clearance Sale', 'type' => 'Percentage', 'value' => '35%', 'products' => 'Old Stock', 'valid_until' => '2024-02-15']
            ],
            'discount_types' => ['Percentage', 'Fixed Amount', 'Buy X Get Y', 'Tiered Pricing']
        ];

        return view('admin.discounts', compact('data'));
    }

    public function pos()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $data = [
            'cart_items' => [],
            'recent_products' => [
                ['sku' => 'IP13P-128', 'name' => 'iPhone 13 Pro', 'price' => 999.00, 'stock' => 25],
                ['sku' => 'SGS22-256', 'name' => 'Samsung Galaxy S22', 'price' => 799.00, 'stock' => 18],
                ['sku' => 'APP-GEN2', 'name' => 'AirPods Pro', 'price' => 249.00, 'stock' => 45]
            ],
            'payment_methods' => ['Cash', 'Credit Card', 'Debit Card', 'Digital Wallet']
        ];

        return view('admin.pos', compact('data'));
    }
}