<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    use LogsActivity;
    protected $fillable = [
        'site_name',
        'favicon',
        'logo',
        'address',
        'phone',
        'email',
        'about_heading',
        'about_text',
        'about_image',
        'primary_color',
        'secondary_color',
        'vision_title',
        'vision_description',
        'vision_image',
        'scope_title',
        'scope_description',
        'scope_image',
        'meta_title',
        'meta_keywords',
        'meta_description',
        'og_image',
        'whatsapp_url',
        'facebook_url',
        'youtube_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'website_qr_url',
        'google_review_url',
        'email_enabled',
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'whatsapp_enabled',
        'whatsapp_api_url',
        'whatsapp_api_token',
        'whatsapp_instance_id',
        'whatsapp_sender_number',
        'whatsapp_country_code',
    ];
}
