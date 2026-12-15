<?php

namespace Database\Seeders;

use App\Models\BoardItem;
use App\Models\BoardSection;
use App\Models\Setting;
use App\Models\UrgentBanner;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@technologywisdom.com'],
            [
                'name' => 'TW Admin',
                'password' => Hash::make('password'),
            ]
        );

        $sections = [
            ['key' => 'announcements', 'label' => 'Company Announcements', 'icon' => 'bi-megaphone', 'sort_order' => 1],
            ['key' => 'hr', 'label' => 'HR Notices', 'icon' => 'bi-people', 'sort_order' => 2],
            ['key' => 'recognition', 'label' => 'Employee Recognition', 'icon' => 'bi-award', 'sort_order' => 3],
            ['key' => 'events', 'label' => 'Events Calendar', 'icon' => 'bi-calendar-event', 'sort_order' => 4],
            ['key' => 'safety', 'label' => 'Safety Notice', 'icon' => 'bi-shield-check', 'sort_order' => 5],
            ['key' => 'kpi', 'label' => 'KPI Dashboard', 'icon' => 'bi-graph-up', 'sort_order' => 6],
            ['key' => 'reviews', 'label' => 'Client Reviews', 'icon' => 'bi-star', 'sort_order' => 7],
            ['key' => 'welcome', 'label' => 'Welcome Board', 'icon' => 'bi-hand-thumbs-up', 'sort_order' => 8],
            ['key' => 'birthdays', 'label' => 'Birthdays', 'icon' => 'bi-cake2', 'sort_order' => 9],
            ['key' => 'training', 'label' => 'Training Updates', 'icon' => 'bi-mortarboard', 'sort_order' => 10],
            ['key' => 'office_status', 'label' => 'Office Updates', 'icon' => 'bi-hdd-network', 'sort_order' => 11],
            ['key' => 'office_photo', 'label' => 'Office Photo', 'icon' => 'bi-image', 'sort_order' => 12],
        ];

        foreach ($sections as $section) {
            BoardSection::query()->updateOrCreate(
                ['key' => $section['key']],
                array_merge($section, ['is_visible' => true])
            );
        }

        BoardItem::query()->delete();

        $items = [
            ['section_key' => 'announcements', 'title' => 'Town Hall Meeting', 'subtitle' => 'Today · 4:00 PM · Main Hall', 'body' => 'Quarterly update with leadership. All teams please join.', 'sort_order' => 1],
            ['section_key' => 'announcements', 'title' => 'Client Demo Friday', 'subtitle' => 'Fri · 11:00 AM', 'body' => 'Product walkthrough for international partner.', 'sort_order' => 2],
            ['section_key' => 'hr', 'title' => 'Timesheet Reminder', 'subtitle' => 'Due Friday 5:00 PM', 'body' => 'Submit weekly timesheets on time for billing accuracy.', 'sort_order' => 1],
            ['section_key' => 'hr', 'title' => 'Leave Policy Update', 'subtitle' => 'Effective this month', 'body' => 'Updated leave request flow is live in the HR portal.', 'sort_order' => 2],
            ['section_key' => 'recognition', 'title' => 'Ayesha Khan', 'subtitle' => 'Delivery Excellence', 'body' => 'Outstanding client delivery and calm leadership under pressure.', 'sort_order' => 1],
            ['section_key' => 'recognition', 'title' => 'Bilal Ahmed', 'subtitle' => 'Team Player Award', 'body' => 'Supported three squads and unblocked critical releases.', 'sort_order' => 2],
            ['section_key' => 'events', 'title' => 'Knowledge Share', 'subtitle' => 'AI Practices', 'item_date' => now()->addDays(2)->toDateString(), 'meta' => ['type' => 'event'], 'sort_order' => 1],
            ['section_key' => 'events', 'title' => 'Pakistan Day Holiday', 'subtitle' => 'Office closed', 'item_date' => now()->startOfMonth()->addDays(22)->toDateString(), 'meta' => ['type' => 'holiday'], 'sort_order' => 2],
            ['section_key' => 'events', 'title' => 'Team Lunch', 'subtitle' => 'Cafeteria', 'item_date' => now()->toDateString(), 'meta' => ['type' => 'event'], 'sort_order' => 3],
            ['section_key' => 'safety', 'title' => 'Fire Drill', 'subtitle' => 'This week', 'body' => 'Know your nearest exit. Assemble at the parking lot muster point.', 'sort_order' => 1],
            ['section_key' => 'safety', 'title' => 'Visitor Badges', 'subtitle' => 'Reception', 'body' => 'All visitors must wear badges while on floor 1.', 'sort_order' => 2],
            ['section_key' => 'kpi', 'title' => 'Delivery Goal', 'percent' => 86, 'body' => 'Sprint commitment vs completed', 'meta' => ['measures' => ['On-time: 92%', 'CSAT: 99%', 'Bugs open: 4']], 'sort_order' => 1],
            ['section_key' => 'reviews', 'title' => 'Yulia Litskevich', 'subtitle' => 'Verified customer', 'body' => 'Professional, responsive, and attentive to every detail.', 'rating' => 5, 'sort_order' => 1],
            ['section_key' => 'reviews', 'title' => 'Stephen Golub', 'subtitle' => 'Verified customer', 'body' => 'Excellent, fast, and affordable work — highly recommended.', 'rating' => 5, 'sort_order' => 2],
            ['section_key' => 'welcome', 'title' => 'Sara Malik', 'subtitle' => 'UI/UX Designer', 'body' => 'Welcome to the Technology Wisdom family!', 'sort_order' => 1],
            ['section_key' => 'welcome', 'title' => 'Hamza Raza', 'subtitle' => 'Backend Developer', 'body' => 'Excited to have you on the platform team.', 'sort_order' => 2],
            ['section_key' => 'birthdays', 'title' => 'Fatima Noor', 'subtitle' => 'Today', 'item_date' => now()->toDateString(), 'body' => 'Happy Birthday!', 'sort_order' => 1],
            ['section_key' => 'birthdays', 'title' => 'Usman Ali', 'subtitle' => 'Upcoming', 'item_date' => now()->addDays(3)->toDateString(), 'body' => 'Birthday this week', 'sort_order' => 2],
            ['section_key' => 'training', 'title' => 'Laravel Advanced', 'subtitle' => 'Room B · 3:00 PM', 'item_date' => now()->addDays(1)->toDateString(), 'body' => 'Internal upskilling for mid-level developers.', 'sort_order' => 1],
            ['section_key' => 'training', 'title' => 'ISO Awareness', 'subtitle' => 'Online · 11:00 AM', 'item_date' => now()->addDays(5)->toDateString(), 'body' => 'Mandatory session for project leads.', 'sort_order' => 2],
            ['section_key' => 'office_status', 'title' => 'Internet', 'status' => 'up', 'body' => 'Primary and backup links healthy.', 'sort_order' => 1],
            ['section_key' => 'office_status', 'title' => 'Email', 'status' => 'up', 'body' => 'Exchange online operating normally.', 'sort_order' => 2],
            ['section_key' => 'office_status', 'title' => 'Dev Servers', 'status' => 'degraded', 'body' => 'Staging rebuild in progress until 2 PM.', 'sort_order' => 3],
            ['section_key' => 'office_photo', 'title' => 'Team Celebration', 'subtitle' => 'Project milestone', 'body' => 'Celebrating 2000+ projects delivered together.', 'image_path' => 'board/office-team.jpg', 'sort_order' => 1],
        ];

        foreach ($items as $item) {
            BoardItem::create(array_merge([
                'is_active' => true,
                'meta' => $item['meta'] ?? null,
            ], $item));
        }

        UrgentBanner::query()->delete();
        UrgentBanner::create([
            'message' => 'URGENT: Network maintenance tonight 10:00–11:00 PM. VPN remains available.',
            'is_active' => true,
            'starts_at' => now()->subHour(),
            'ends_at' => now()->addDays(2),
        ]);

        foreach ([
            'company_name' => 'Technology Wisdom',
            'tagline' => 'Digital Notice Board',
            'footer_text' => '23+ years · 2000+ projects · Trusted globally',
            'refresh_seconds' => '60',
            'rotation_seconds' => '10',
        ] as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
