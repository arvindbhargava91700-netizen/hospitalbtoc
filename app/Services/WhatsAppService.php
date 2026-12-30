<?php

namespace App\Services;

use App\Models\WebSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send a WhatsApp message using dynamic Notification Setting credentials.
     *
     * @return array{ok: bool, message: string, status?: int|null}
     */
    public static function send(string $phone, string $message): array
    {
        $setting = WebSetting::first();

        if (! $setting || ! $setting->whatsapp_enabled) {
            return ['ok' => false, 'message' => 'WhatsApp notifications are disabled.'];
        }

        if (empty($setting->whatsapp_api_url) || empty($setting->whatsapp_api_token)) {
            return ['ok' => false, 'message' => 'WhatsApp API URL or Token is not configured.'];
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (! $digits) {
            return ['ok' => false, 'message' => 'Invalid phone number.'];
        }

        $countryDigits = preg_replace('/\D+/', '', $setting->whatsapp_country_code ?: '91');
        $fullNumber = str_starts_with($digits, $countryDigits) ? $digits : ($countryDigits . $digits);

        try {
            $baseUrl = rtrim($setting->whatsapp_api_url, '/');
            $isWhatsbot = str_contains($baseUrl, 'whatsbot.tech') || str_contains($baseUrl, 'send_sms');
            $isMetaGraph = str_contains($baseUrl, 'graph.facebook.com');

            if ($isWhatsbot) {
                $params = [
                    'api_token' => $setting->whatsapp_api_token,
                    'mobile' => $fullNumber,
                    'message' => $message,
                ];
                if (! empty($setting->whatsapp_instance_id)) {
                    $params['device_id'] = $setting->whatsapp_instance_id;
                }

                $response = Http::timeout(15)->get($baseUrl, $params);
                $json = $response->json();

                if ($response->successful() && is_array($json) && ! empty($json['status'])) {
                    return [
                        'ok' => true,
                        'message' => $json['msg'] ?? 'Message added to Queue',
                        'status' => $response->status(),
                    ];
                }

                $errMsg = is_array($json)
                    ? ($json['msg'] ?? $json['message'] ?? $response->body())
                    : $response->body();

                Log::warning('WhatsBot send failed', [
                    'phone' => $fullNumber,
                    'status' => $response->status(),
                    'response' => $errMsg,
                ]);

                return ['ok' => false, 'message' => (string) $errMsg, 'status' => $response->status()];
            }

            if ($isMetaGraph && $setting->whatsapp_instance_id) {
                $endpoint = $baseUrl . '/' . trim($setting->whatsapp_instance_id, '/') . '/messages';
                $payload = [
                    'messaging_product' => 'whatsapp',
                    'to' => $fullNumber,
                    'type' => 'text',
                    'text' => ['body' => $message],
                ];
            } else {
                $endpoint = $baseUrl;
                $payload = [
                    'to' => $fullNumber,
                    'phone' => $fullNumber,
                    'message' => $message,
                    'instance_id' => $setting->whatsapp_instance_id,
                ];
            }

            $response = Http::withToken($setting->whatsapp_api_token)
                ->timeout(15)
                ->acceptJson()
                ->post($endpoint, $payload);

            if ($response->successful()) {
                return ['ok' => true, 'message' => 'Message sent successfully.', 'status' => $response->status()];
            }

            Log::warning('WhatsApp API send failed', [
                'phone' => $fullNumber,
                'status' => $response->status(),
                'response' => $response->body(),
            ]);

            return ['ok' => false, 'message' => $response->body(), 'status' => $response->status()];
        } catch (\Throwable $e) {
            Log::error('WhatsApp send exception', [
                'phone' => $fullNumber,
                'error' => $e->getMessage(),
            ]);

            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }
}
