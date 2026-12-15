<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notice;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalNotices' => Notice::count(),
            'activeNotices' => Notice::published()->count(),
            'urgentNotices' => Notice::published()->where('priority', 'urgent')->count(),
            'categoriesCount' => Category::count(),
            'recentNotices' => Notice::with('category')->latest()->take(6)->get(),
        ]);
    }
}
