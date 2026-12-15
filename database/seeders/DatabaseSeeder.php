<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@technologywisdom.com'],
            [
                'name' => 'TW Admin',
                'password' => Hash::make('password'),
            ]
        );

        $categories = collect([
            ['name' => 'Announcement', 'color' => '#0156D1', 'sort_order' => 1],
            ['name' => 'Event', 'color' => '#0693E3', 'sort_order' => 2],
            ['name' => 'HR', 'color' => '#0A58CA', 'sort_order' => 3],
            ['name' => 'Celebration', 'color' => '#198754', 'sort_order' => 4],
            ['name' => 'Achievement', 'color' => '#F24A4A', 'sort_order' => 5],
        ])->mapWithKeys(function (array $item) {
            $category = Category::query()->updateOrCreate(
                ['slug' => str($item['name'])->slug()->toString()],
                $item
            );

            return [$item['name'] => $category];
        });

        $samples = [
            [
                'category' => 'Announcement',
                'title' => 'Welcome to TW Notice Board',
                'body' => 'This digital notice board keeps the Technology Wisdom team aligned with company updates, events, and wins — all in one place.',
                'priority' => 'important',
                'is_pinned' => true,
            ],
            [
                'category' => 'Achievement',
                'title' => '2000+ Projects Delivered',
                'body' => 'A big thank you to every team member. Our collective delivery milestone reflects 23+ years of trusted engineering and design.',
                'priority' => 'urgent',
                'is_pinned' => true,
            ],
            [
                'category' => 'Event',
                'title' => 'Friday Knowledge Share — 4:00 PM',
                'body' => 'Join the internal session on Responsible AI practices and client delivery patterns. Meeting room + Google Meet link in Slack.',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
            [
                'category' => 'HR',
                'title' => 'Timesheet Reminder',
                'body' => 'Please submit weekly timesheets by Friday 5:00 PM. Late submissions affect project billing and capacity planning.',
                'priority' => 'important',
                'is_pinned' => false,
            ],
            [
                'category' => 'Celebration',
                'title' => 'Happy Work Anniversary, Team Leads!',
                'body' => 'Celebrating another year of leadership, mentorship, and quality delivery. Cake in the pantry at 3:30 PM.',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
            [
                'category' => 'Announcement',
                'title' => 'Office Network Maintenance',
                'body' => 'Scheduled maintenance tonight from 10:00 PM to 11:00 PM. VPN access remains available for remote work.',
                'priority' => 'normal',
                'is_pinned' => false,
            ],
        ];

        foreach ($samples as $sample) {
            Notice::query()->updateOrCreate(
                ['title' => $sample['title']],
                [
                    'category_id' => $categories[$sample['category']]->id,
                    'user_id' => $admin->id,
                    'body' => $sample['body'],
                    'priority' => $sample['priority'],
                    'is_pinned' => $sample['is_pinned'],
                    'is_active' => true,
                    'starts_at' => now()->subDay(),
                    'ends_at' => now()->addMonths(2),
                ]
            );
        }

        $settings = [
            'company_name' => 'Technology Wisdom',
            'tagline' => 'Stay informed. Stay aligned.',
            'footer_text' => '23+ years · 2000+ projects · Trusted globally',
            'rotation_seconds' => '10',
            'refresh_seconds' => '60',
        ];

        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
