<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'users' => User::count(),
        ];

        $permissions = [
            'Gestionar productos',
            'Gestionar pedidos',
            'Ver usuarios (solo lectura)',
        ];

        return view('admin.dashboard', compact('stats', 'permissions'));
    }
}

