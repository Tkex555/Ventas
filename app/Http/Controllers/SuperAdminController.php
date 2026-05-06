<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class SuperAdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'admins' => User::whereIn('role', ['admin', 'superadmin'])->count(),
        ];

        $permissions = [
            'Todo lo de Admin',
            'Gestionar usuarios y roles',
            'Acceso total a configuración global',
        ];

        return view('superadmin.dashboard', compact('stats', 'permissions'));
    }
}

