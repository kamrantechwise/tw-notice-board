<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'companyName' => Setting::getValue('company_name', 'Technology Wisdom'),
            'tagline' => Setting::getValue('tagline', 'Stay informed. Stay aligned.'),
            'footerText' => Setting::getValue('footer_text', '23+ years · 2000+ projects · Trusted globally'),
            'rotationSeconds' => Setting::getValue('rotation_seconds', '10'),
            'refreshSeconds' => Setting::getValue('refresh_seconds', '60'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:180'],
            'footer_text' => ['required', 'string', 'max:255'],
            'rotation_seconds' => ['required', 'integer', 'min:5', 'max:60'],
            'refresh_seconds' => ['required', 'integer', 'min:15', 'max:300'],
        ]);

        foreach ($data as $key => $value) {
            Setting::setValue($key, (string) $value);
        }

        return back()->with('success', 'Board settings saved.');
    }
}
