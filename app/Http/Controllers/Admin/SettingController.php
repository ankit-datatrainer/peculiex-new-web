<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index(): View
    {
        return view('admin.settings.index');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            /* Brand */
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:190'],
            'nav_cta_label' => ['nullable', 'string', 'max:40'],

            /* Contact */
            'contact_email' => ['required', 'email', 'max:190'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_location' => ['nullable', 'string', 'max:190'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'contact_city' => ['nullable', 'string', 'max:120'],
            'contact_country' => ['nullable', 'string', 'max:120'],

            /* Socials */
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'social_whatsapp' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],

            /* Footer + homepage copy */
            'footer_heading' => ['nullable', 'string', 'max:80'],
            'footer_blurb' => ['nullable', 'string', 'max:400'],
            'footer_tagline' => ['nullable', 'string', 'max:80'],
            'home_blog_heading' => ['nullable', 'string', 'max:120'],
            'home_blog_sub' => ['nullable', 'string', 'max:300'],

            /* Blog copy */
            'blog_heading' => ['nullable', 'string', 'max:80'],
            'blog_lead' => ['nullable', 'string', 'max:300'],
            'newsletter_heading' => ['nullable', 'string', 'max:120'],
            'newsletter_lead' => ['nullable', 'string', 'max:300'],

            /* Contact page copy */
            'contact_form_heading' => ['nullable', 'string', 'max:120'],
            'contact_form_sub' => ['nullable', 'string', 'max:300'],

            /* Uploads */
            'site_logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'site_favicon_file' => ['nullable', 'image', 'mimes:png,ico,jpg,webp', 'max:1024'],
        ]);

        foreach (['site_logo' => 'site_logo_file', 'site_favicon' => 'site_favicon_file'] as $key => $field) {
            if ($request->hasFile($field)) {
                $old = Setting::get($key);
                if ($old && ! str_starts_with($old, 'http')) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($key, $request->file($field)->store('brand', 'public'), 'brand', 'image');
            }

            if ($request->boolean('remove_'.$key)) {
                $old = Setting::get($key);
                if ($old && ! str_starts_with($old, 'http')) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($key, null, 'brand', 'image');
            }
        }

        unset($data['site_logo_file'], $data['site_favicon_file']);

        Setting::putMany($data, 'general');

        return back()->with('success', 'Site settings saved.');
    }
}
