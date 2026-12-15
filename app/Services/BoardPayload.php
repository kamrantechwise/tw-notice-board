<?php

namespace App\Services;

use App\Models\BoardSection;
use App\Models\Setting;
use App\Models\UrgentBanner;

class BoardPayload
{
    public function build(): array
    {
        $sections = BoardSection::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->with(['activeItems'])
            ->get()
            ->map(fn (BoardSection $section) => [
                'key' => $section->key,
                'label' => $section->label,
                'icon' => $section->icon,
                'items' => $section->activeItems->map(fn ($item) => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'subtitle' => $item->subtitle,
                    'body' => $item->body,
                    'meta' => $item->meta ?? [],
                    'image_url' => $item->image_url,
                    'item_date' => optional($item->item_date)->toDateString(),
                    'item_date_label' => optional($item->item_date)->format('M j'),
                    'rating' => $item->rating,
                    'percent' => $item->percent,
                    'status' => $item->status,
                ])->values(),
            ])
            ->values();

        $banner = UrgentBanner::live()->latest('id')->first();

        return [
            'company_name' => Setting::getValue('company_name', 'Technology Wisdom'),
            'tagline' => Setting::getValue('tagline', 'Digital Notice Board'),
            'footer_text' => Setting::getValue('footer_text', 'Stay informed. Stay aligned.'),
            'refresh_seconds' => (int) Setting::getValue('refresh_seconds', 60),
            'generated_at' => now()->toIso8601String(),
            'urgent_banner' => $banner?->message,
            'sections' => $sections,
            'calendar_month' => now()->format('F Y'),
            'calendar_days' => $this->calendarDays($sections),
        ];
    }

    private function calendarDays($sections): array
    {
        $eventsSection = collect($sections)->firstWhere('key', 'events');
        $events = collect($eventsSection['items'] ?? []);

        $marked = $events
            ->filter(fn ($item) => ! empty($item['item_date']))
            ->mapWithKeys(function ($item) {
                $day = (int) date('j', strtotime($item['item_date']));

                return [$day => [
                    'title' => $item['title'],
                    'type' => $item['meta']['type'] ?? 'event',
                ]];
            });

        $start = now()->startOfMonth();
        $daysInMonth = $start->daysInMonth;
        $startWeekday = (int) $start->dayOfWeek; // 0 Sun

        $cells = [];
        for ($i = 0; $i < $startWeekday; $i++) {
            $cells[] = null;
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $cells[] = [
                'day' => $day,
                'is_today' => $day === (int) now()->day,
                'event' => $marked[$day] ?? null,
            ];
        }

        return $cells;
    }
}
