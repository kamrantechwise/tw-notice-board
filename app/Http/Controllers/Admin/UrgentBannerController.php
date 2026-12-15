<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UrgentBanner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UrgentBannerController extends Controller
{
    public function edit(): View
    {
        $banner = UrgentBanner::latest('id')->first() ?? new UrgentBanner([
            'is_active' => false,
        ]);

        return view('admin.banner.edit', compact('banner'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $banner = UrgentBanner::latest('id')->first();

        if ($banner) {
            $banner->update($data);
        } else {
            UrgentBanner::create($data);
        }

        return back()->with('success', 'Urgent banner saved.');
    }
}
