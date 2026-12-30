<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ActivityLogger
{
    private const HIDDEN_FIELDS = [
        'password',
        'remember_token',
        'mail_password',
        'whatsapp_api_token',
        'updated_at',
        'created_at',
    ];

    public static function log(
        string $action,
        string $module,
        ?int $recordId = null,
        ?string $description = null,
        ?array $oldData = null,
        ?array $newData = null,
        ?string $actorType = null,
        ?int $actorId = null,
        ?string $actorName = null,
        ?string $actorEmail = null
    ): void {
        try {
            if (! Schema::hasTable('activity_logs')) {
                return;
            }

            if ($actorType === null) {
                [$actorType, $actorId, $actorName, $actorEmail] = self::detectActor();
            }

            $request = app()->bound('request') ? request() : null;
            $userAgent = $request?->userAgent() ?? '';

            ActivityLog::create([
                'actor_type' => $actorType,
                'actor_id' => $actorId,
                'actor_name' => $actorName,
                'actor_email' => $actorEmail,
                'action' => $action,
                'module' => $module,
                'record_id' => $recordId,
                'description' => $description,
                'old_data' => $oldData ? self::maskSensitive($oldData) : null,
                'new_data' => $newData ? self::maskSensitive($newData) : null,
                'ip_address' => $request?->ip(),
                'browser' => self::parseBrowser($userAgent),
                'platform' => self::parsePlatform($userAgent),
                'user_agent' => $userAgent ?: null,
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('ActivityLogger failed: ' . $e->getMessage());
        }
    }

    public static function detectActor(): array
    {
        if (Auth::guard('admin')->check()) {
            $u = Auth::guard('admin')->user();

            return ['admin', $u->id, $u->name ?? 'Admin', $u->email ?? null];
        }

        if (Auth::guard('doctor')->check()) {
            $u = Auth::guard('doctor')->user();

            return ['doctor', $u->id, $u->name ?? 'Doctor', $u->email ?? null];
        }

        if (Auth::guard('web')->check()) {
            $u = Auth::guard('web')->user();

            return [$u->role ?? 'customer', $u->id, $u->name ?? 'User', $u->email ?? null];
        }

        return ['guest', null, 'Guest', null];
    }

    public static function maskSensitive(array $data): array
    {
        $clean = [];
        foreach ($data as $key => $value) {
            if (in_array($key, self::HIDDEN_FIELDS, true)) {
                if (in_array($key, ['password', 'mail_password', 'whatsapp_api_token'], true)) {
                    $clean[$key] = '***HIDDEN***';
                }

                continue;
            }
            $clean[$key] = $value;
        }

        return $clean;
    }

    public static function parseBrowser(string $ua): string
    {
        if ($ua === '') {
            return 'Unknown';
        }
        if (preg_match('/Edg\/([\d.]+)/i', $ua, $m)) {
            return 'Edge ' . explode('.', $m[1])[0];
        }
        if (preg_match('/OPR\/([\d.]+)/i', $ua, $m)) {
            return 'Opera ' . explode('.', $m[1])[0];
        }
        if (preg_match('/Chrome\/([\d.]+)/i', $ua, $m)) {
            return 'Chrome ' . explode('.', $m[1])[0];
        }
        if (preg_match('/Firefox\/([\d.]+)/i', $ua, $m)) {
            return 'Firefox ' . explode('.', $m[1])[0];
        }
        if (preg_match('/Version\/([\d.]+).*Safari/i', $ua, $m)) {
            return 'Safari ' . explode('.', $m[1])[0];
        }
        if (stripos($ua, 'Postman') !== false) {
            return 'Postman';
        }

        return 'Other';
    }

    public static function parsePlatform(string $ua): string
    {
        if ($ua === '') {
            return 'Unknown';
        }
        if (stripos($ua, 'Windows') !== false) {
            return 'Windows';
        }
        if (stripos($ua, 'Android') !== false) {
            return 'Android';
        }
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) {
            return 'iOS';
        }
        if (stripos($ua, 'Mac OS X') !== false || stripos($ua, 'Macintosh') !== false) {
            return 'macOS';
        }
        if (stripos($ua, 'Linux') !== false) {
            return 'Linux';
        }

        return 'Other';
    }
}
