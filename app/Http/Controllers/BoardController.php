<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class BoardController extends Controller
{
    public function show(): View
    {
        return view('board.show', [
            'notices' => $this->boardNotices(),
            'companyName' => Setting::getValue('company_name', 'Technology Wisdom'),
            'tagline' => Setting::getValue('tagline', 'Stay informed. Stay aligned.'),
            'footerText' => Setting::getValue('footer_text', '23+ years · 2000+ projects · Trusted globally'),
            'rotationSeconds' => (int) Setting::getValue('rotation_seconds', 10),
            'refreshSeconds' => (int) Setting::getValue('refresh_seconds', 60),
        ]);
    }

    public function feed(): JsonResponse
    {
        return response()->json([
            'notices' => $this->boardNotices(),
            'company_name' => Setting::getValue('company_name', 'Technology Wisdom'),
            'tagline' => Setting::getValue('tagline', 'Stay informed. Stay aligned.'),
            'footer_text' => Setting::getValue('footer_text', '23+ years · 2000+ projects · Trusted globally'),
            'rotation_seconds' => (int) Setting::getValue('rotation_seconds', 10),
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    private function boardNotices()
    {
        return Notice::forBoard()->get()->map(function (Notice $notice) {
            return [
                'id' => $notice->id,
                'title' => $notice->title,
                'body' => $notice->body,
                'priority' => $notice->priority,
                'is_pinned' => $notice->is_pinned,
                'image_url' => $notice->image_url,
                'category' => [
                    'name' => $notice->category?->name,
                    'color' => $notice->category?->color ?? '#0156D1',
                ],
                'created_at' => optional($notice->created_at)->toDayDateTimeString(),
            ];
        })->values();
    }
}
