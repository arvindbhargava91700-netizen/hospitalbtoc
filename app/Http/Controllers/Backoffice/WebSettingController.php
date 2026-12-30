<?php

namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;
use App\Models\WebSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class WebSettingController extends Controller
{
    public function edit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'favicon' => 'images/favicon.ico',
            'logo' => 'images/logo.webp',
            'address' => 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022',
            'phone' => '9305196507',
            'email' => 'support@maxcurehospital.com',
        ]);

        return view('backoffice.settings.web', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'file', 'mimes:ico,png,webp,jpg,jpeg', 'max:1024'],
        ]);

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $data['logo'] = 'uploads/settings/' . $filename;
        }

        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $data['favicon'] = 'uploads/settings/' . $filename;
        }

        $setting->update($data);

        return redirect()->route('backoffice.settings.web')->with('success', 'Web settings updated successfully.');
    }

    public function aboutEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'about_heading' => 'Best Medical Care For Yourself and Your Family',
            'about_text' => 'Max Cure Hospital is an NABH-certified healthcare centre in Kanpur providing safe, ethical, and compassionate treatment with modern facilities, 24×7 emergency care, ICU, operation theatres, inbuilt laboratory, and pharmacy.',
            'about_image' => 'img/about.jpg',
        ]);

        return view('backoffice.cms.about', compact('setting'));
    }

    public function aboutUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'about_heading' => ['required', 'string', 'max:255'],
            'about_text' => ['required', 'string'],
            'about_image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('about_image')) {
            $file = $request->file('about_image');
            $filename = 'about_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/cms'), $filename);
            $data['about_image'] = 'uploads/cms/' . $filename;
        }

        $setting->update($data);

        return redirect()->route('backoffice.cms.about')->with('success', 'About section updated successfully.');
    }

    public function colorEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'primary_color' => '#13c5dd',
            'secondary_color' => '#1d2a4d',
        ]);

        return view('backoffice.settings.color', compact('setting'));
    }

    public function colorUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'primary_color' => ['required', 'string', 'max:20'],
            'secondary_color' => ['required', 'string', 'max:20'],
        ]);

        $setting->update($data);

        return redirect()->route('backoffice.settings.color')->with('success', 'Theme colors updated successfully.');
    }

    public function visionScopeEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'vision_title' => 'Our Vision',
            'vision_description' => 'To be the most trusted NABH-certified healthcare centre in Kanpur, delivering ethical, affordable, and compassionate medical care.',
            'vision_image' => 'img/about.jpg',
            'scope_title' => 'Our Scope of Services',
            'scope_description' => '24×7 Emergency, ICU with Central Oxygen & Suction, 2 Operation Theatres, Inbuilt Lab, 24×7 X-Ray, Pharmacy, and Ambulance with Oxygen Support.',
            'scope_image' => 'img/hero.jpg',
        ]);

        return view('backoffice.cms.vision-scope', compact('setting'));
    }

    public function visionScopeUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'vision_title' => ['required', 'string', 'max:255'],
            'vision_description' => ['required', 'string'],
            'vision_image' => ['nullable', 'image', 'max:4096'],
            'scope_title' => ['required', 'string', 'max:255'],
            'scope_description' => ['required', 'string'],
            'scope_image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('vision_image')) {
            $file = $request->file('vision_image');
            $filename = 'vision_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/cms'), $filename);
            $data['vision_image'] = 'uploads/cms/' . $filename;
        }

        if ($request->hasFile('scope_image')) {
            $file = $request->file('scope_image');
            $filename = 'scope_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/cms'), $filename);
            $data['scope_image'] = 'uploads/cms/' . $filename;
        }

        $setting->update($data);

        return redirect()->route('backoffice.cms.vision_scope')->with('success', 'Vision & Scope updated successfully.');
    }

    public function seoEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'meta_title' => 'Max Cure Hospital - NABH Certified Care in Kanpur',
            'meta_keywords' => 'Max Cure Hospital, Kanpur, 24x7 Emergency, ICU, Neurosurgery, Orthopedics, Obs & Gynae',
            'meta_description' => 'Max Cure Hospital is an NABH-certified 50-bedded hospital in Gujaini, Kanpur offering 24x7 emergency, ICU, operation theatres, inbuilt lab, X-Ray, and pharmacy.',
            'og_image' => 'images/logo.webp',
        ]);

        return view('backoffice.settings.seo', compact('setting'));
    }

    public function seoUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'meta_description' => ['required', 'string', 'max:500'],
            'og_image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('og_image')) {
            $file = $request->file('og_image');
            $filename = 'og_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/settings'), $filename);
            $data['og_image'] = 'uploads/settings/' . $filename;
        }

        $setting->update($data);

        return redirect()->route('backoffice.settings.seo')->with('success', 'SEO & Meta tags updated successfully.');
    }

    public function socialMediaEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
            'whatsapp_url' => 'https://wa.me/919305196507',
        ]);

        return view('backoffice.cms.social-media', compact('setting'));
    }

    public function socialMediaUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'whatsapp_url' => ['nullable', 'url', 'max:500'],
            'facebook_url' => ['nullable', 'url', 'max:500'],
            'youtube_url' => ['nullable', 'url', 'max:500'],
            'instagram_url' => ['nullable', 'url', 'max:500'],
            'twitter_url' => ['nullable', 'url', 'max:500'],
            'linkedin_url' => ['nullable', 'url', 'max:500'],
        ]);

        $setting->update($data);

        return redirect()->route('backoffice.cms.social_media')->with('success', 'Social media links updated successfully.');
    }

    public function emailEdit(Request $request)
    {
        $tab = $request->query('tab', 'email');
        if (! in_array($tab, ['email', 'whatsapp'], true)) {
            $tab = 'email';
        }

        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
        ]);

        // Pre-populate defaults if not yet saved
        $defaults = [
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.gmail.com',
            'mail_port' => '587',
            'mail_username' => 'testinglifeinfotech@gmail.com',
            'mail_password' => 'kjhuhfgpwckwuzvc',
            'mail_encryption' => 'tls',
            'mail_from_address' => 'testinglifeinfotech@gmail.com',
            'mail_from_name' => 'Max Care Hospital',
            'whatsapp_country_code' => '+91',
        ];

        $dirty = false;
        foreach ($defaults as $key => $val) {
            if (empty($setting->{$key})) {
                $setting->{$key} = $val;
                $dirty = true;
            }
        }
        if ($dirty) {
            $setting->save();
        }

        return view('backoffice.settings.email', compact('setting', 'tab'));
    }

    public function whatsappUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'whatsapp_api_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_api_token' => ['nullable', 'string', 'max:500'],
            'whatsapp_instance_id' => ['nullable', 'string', 'max:255'],
            'whatsapp_sender_number' => ['nullable', 'string', 'max:50'],
            'whatsapp_country_code' => ['nullable', 'string', 'max:10'],
        ]);

        $data['whatsapp_enabled'] = $request->boolean('whatsapp_enabled');

        if (empty($data['whatsapp_api_token'])) {
            unset($data['whatsapp_api_token']);
        }

        $setting->update($data);

        return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
            ->with('success', 'WhatsApp settings updated successfully.');
    }

    public function sendTestWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'test_phone' => ['required', 'string', 'max:20'],
            'test_message' => ['nullable', 'string', 'max:500'],
        ]);

        $setting = WebSetting::first();
        if (! $setting || ! $setting->whatsapp_api_url || ! $setting->whatsapp_api_token) {
            return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                ->withErrors(['test_phone' => 'Please save your WhatsApp API URL and API Token first.']);
        }

        if (! $setting->whatsapp_enabled) {
            return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                ->withErrors(['test_phone' => 'WhatsApp notifications are currently disabled. Please enable the switch and save first.']);
        }

        $digits = preg_replace('/\D+/', '', $validated['test_phone']);
        $countryDigits = preg_replace('/\D+/', '', $setting->whatsapp_country_code ?: '91');
        $fullNumber = str_starts_with($digits, $countryDigits) ? $digits : ($countryDigits . $digits);

        $siteName = $setting->site_name ?: 'Max Cure Hospital';
        $messageText = trim((string) ($validated['test_message'] ?? ''))
            ?: "Test WhatsApp message from {$siteName}. Your WhatsApp API configuration is working! (" . now()->format('d M Y, h:i A') . ')';

        try {
            $baseUrl = rtrim($setting->whatsapp_api_url, '/');
            $isWhatsbot = str_contains($baseUrl, 'whatsbot.tech') || str_contains($baseUrl, 'send_sms');
            $isMetaGraph = str_contains($baseUrl, 'graph.facebook.com');

            if ($isWhatsbot) {
                $params = [
                    'api_token' => $setting->whatsapp_api_token,
                    'mobile' => $fullNumber,
                    'message' => $messageText,
                ];
                if (! empty($setting->whatsapp_instance_id)) {
                    $params['device_id'] = $setting->whatsapp_instance_id;
                }

                $response = Http::timeout(15)->get($baseUrl, $params);
                $json = $response->json();

                if ($response->successful() && is_array($json) && ! empty($json['status'])) {
                    $apiMsg = $json['msg'] ?? 'Message added to Queue';
                    $deviceInfo = isset($json['device_name']) ? " via {$json['device_name']}" : '';

                    return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                        ->with('success', "WhatsApp test sent to +{$fullNumber}{$deviceInfo}: {$apiMsg}");
                }

                $errMsg = is_array($json)
                    ? ($json['msg'] ?? $json['message'] ?? $response->body())
                    : $response->body();

                return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                    ->withErrors(['test_phone' => "WhatsBot error (HTTP {$response->status()}): " . \Illuminate\Support\Str::limit((string) $errMsg, 250)]);
            }

            if ($isMetaGraph && $setting->whatsapp_instance_id) {
                $endpoint = $baseUrl . '/' . trim($setting->whatsapp_instance_id, '/') . '/messages';
                $payload = [
                    'messaging_product' => 'whatsapp',
                    'to' => $fullNumber,
                    'type' => 'text',
                    'text' => ['body' => $messageText],
                ];
            } else {
                $endpoint = $baseUrl;
                $payload = [
                    'to' => $fullNumber,
                    'phone' => $fullNumber,
                    'message' => $messageText,
                    'instance_id' => $setting->whatsapp_instance_id,
                ];
            }

            $response = Http::withToken($setting->whatsapp_api_token)
                ->timeout(15)
                ->acceptJson()
                ->post($endpoint, $payload);

            if ($response->successful()) {
                return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                    ->with('success', "Test WhatsApp message sent successfully to +{$fullNumber} (HTTP {$response->status()}).");
            }

            $errorBody = \Illuminate\Support\Str::limit($response->body(), 250);

            return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                ->withErrors(['test_phone' => "WhatsApp API error (HTTP {$response->status()}): {$errorBody}"]);
        } catch (\Throwable $e) {
            return redirect()->route('backoffice.settings.email', ['tab' => 'whatsapp'])
                ->withErrors(['test_phone' => 'Failed to send test WhatsApp message: ' . $e->getMessage()]);
        }
    }

    public function emailUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'mail_mailer' => ['required', 'in:smtp,sendmail,log'],
            'mail_host' => ['required', 'string', 'max:255'],
            'mail_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['required', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:tls,ssl'],
            'mail_from_address' => ['required', 'email', 'max:255'],
            'mail_from_name' => ['required', 'string', 'max:255'],
        ]);

        $data['email_enabled'] = $request->boolean('email_enabled');

        if (empty($data['mail_password'])) {
            unset($data['mail_password']);
        }

        $setting->update($data);

        return redirect()->route('backoffice.settings.email')->with('success', 'Email / SMTP settings updated successfully.');
    }

    public function sendTestEmail(Request $request)
    {
        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        $setting = WebSetting::first();
        if (! $setting || ! $setting->mail_host || ! $setting->mail_username) {
            return redirect()->route('backoffice.settings.email')
                ->withErrors(['test_email' => 'Please save your SMTP configuration first.']);
        }

        if (! $setting->email_enabled) {
            return redirect()->route('backoffice.settings.email')
                ->withErrors(['test_email' => 'Email notifications are currently disabled. Please enable the switch and save first.']);
        }

        try {
            Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
            Config::set('mail.mailers.smtp.host', $setting->mail_host);
            Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
            Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);
            Config::set('mail.mailers.smtp.username', $setting->mail_username);
            Config::set('mail.mailers.smtp.password', $setting->mail_password);
            Config::set('mail.from.address', $setting->mail_from_address ?: $setting->mail_username);
            Config::set('mail.from.name', $setting->mail_from_name ?: ($setting->site_name ?: config('app.name')));

            Mail::purge('smtp');

            $siteName = $setting->mail_from_name ?: ($setting->site_name ?: 'Max Cure Hospital');
            Mail::raw(
                "This is a test email from {$siteName}.\n\nYour SMTP Email Settings are working properly!\nSent at: " . now()->format('d M Y, h:i A'),
                function ($message) use ($validated, $siteName) {
                    $message->to($validated['test_email'])
                        ->subject("Test Email - {$siteName}");
                }
            );

            return redirect()->route('backoffice.settings.email')
                ->with('success', 'Test email sent successfully to ' . $validated['test_email'] . '.');
        } catch (\Throwable $e) {
            return redirect()->route('backoffice.settings.email')
                ->withErrors(['test_email' => 'Failed to send test email: ' . $e->getMessage()]);
        }
    }

    public function qrEdit()
    {
        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
        ]);

        $dirty = false;
        if (empty($setting->website_qr_url)) {
            $setting->website_qr_url = url('/');
            $dirty = true;
        }
        if (empty($setting->google_review_url)) {
            $setting->google_review_url = 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';
            $dirty = true;
        }
        if ($dirty) {
            $setting->save();
        }

        return view('backoffice.settings.qr-codes', compact('setting'));
    }

    public function qrUpdate(Request $request)
    {
        $setting = WebSetting::firstOrCreate([]);

        $data = $request->validate([
            'website_qr_url' => ['nullable', 'url', 'max:500'],
            'google_review_url' => ['nullable', 'url', 'max:500'],
        ]);

        if (empty($data['website_qr_url'])) {
            $data['website_qr_url'] = url('/');
        }

        $setting->update($data);

        return redirect()->route('backoffice.settings.qr')
            ->with('success', 'QR Code links updated successfully.');
    }

    public function qrPrint(string $type)
    {
        abort_unless(in_array($type, ['website', 'google-review'], true), 404);

        $setting = WebSetting::firstOrCreate([], [
            'site_name' => 'Max Cure Hospital',
        ]);

        $websiteUrl = $setting->website_qr_url ?: url('/');
        $googleReviewUrl = $setting->google_review_url ?: 'https://www.google.com/maps/place/Max+Cure+Hospital/@26.4367809,80.2713089,17z/data=!4m6!3m5!1s0x399c49a9df1a1ce7:0xc1e5d7046cbb6952!8m2!3d26.4367526!4d80.271411';

        $isReview = $type === 'google-review';
        $qrUrl = $isReview ? $googleReviewUrl : $websiteUrl;
        $qrTitle = $isReview ? 'Rate Us on Google' : 'Visit Our Website';
        $qrSubtitle = $isReview
            ? 'Your feedback helps us serve you better. Scan the QR code below with your phone camera to leave a Google Review!'
            : 'Book appointments, view doctors, explore departments & check pharmacy availability. Scan the QR code below!';

        return view('backoffice.settings.qr-print', compact('setting', 'type', 'isReview', 'qrUrl', 'qrTitle', 'qrSubtitle'));
    }
}
