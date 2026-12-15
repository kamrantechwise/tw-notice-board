<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BoardItem;
use App\Models\BoardSection;
use App\Models\UrgentBanner;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'sections' => BoardSection::orderBy('sort_order')->withCount('items')->get(),
            'visibleCount' => BoardSection::where('is_visible', true)->count(),
            'itemCount' => BoardItem::count(),
            'activeBanner' => UrgentBanner::live()->latest('id')->first(),
        ]);
    }
}
