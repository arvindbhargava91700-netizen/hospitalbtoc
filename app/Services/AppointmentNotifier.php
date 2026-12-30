<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\WebSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AppointmentNotifier
{
    public static function sendBookingConfirmation(Appointment $appointment): void
    {
        $setting = WebSetting::first();
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';

        self::dispatch(
            $appointment,
            $setting,
            'Appointment Confirmation',
            "Appointment Confirmation #{$appointment->id} - {$siteName}",
            "Thank you for choosing <strong>{$siteName}</strong>. Your appointment request has been successfully received. Here is a summary of your booking details:",
            '✅',
            'Thank you for booking with us! Here are your details:',
            'ℹ️ _Please arrive 15 minutes before your scheduled slot._'
        );
    }

    public static function sendStatusUpdate(Appointment $appointment): void
    {
        $setting = WebSetting::first();
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';
        $status = strtolower((string) $appointment->status);

        if ($status === 'confirmed') {
            self::dispatch(
                $appointment,
                $setting,
                'Appointment Confirmed',
                "Appointment Confirmed #{$appointment->id} - {$siteName}",
                "Great news! Your appointment at <strong>{$siteName}</strong> has been <strong>Confirmed</strong>. Please review your confirmed details below:",
                '✅',
                'Great news! Your appointment has been *Confirmed*:',
                'ℹ️ _Please arrive 15 minutes before your scheduled slot with previous reports._'
            );
        } elseif ($status === 'cancelled') {
            self::dispatch(
                $appointment,
                $setting,
                'Appointment Cancelled',
                "Appointment Cancelled #{$appointment->id} - {$siteName}",
                "We regret to inform you that your appointment at <strong>{$siteName}</strong> has been <strong>Cancelled</strong>. Please call our helpline to reschedule.",
                '❌',
                'Your appointment has been *Cancelled*:',
                'ℹ️ _Please call our helpline if you would like to reschedule._'
            );
        }
    }

    public static function sendPrescription(Prescription $prescription): void
    {
        $prescription->loadMissing(['appointment', 'doctor', 'items']);
        $appointment = $prescription->appointment;
        $doctor = $prescription->doctor;
        if (! $appointment) {
            return;
        }

        $setting = WebSetting::first();
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';
        $phone = $setting?->phone ?: '9305196507';
        $address = $setting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022';

        // 1. WhatsApp Prescription Message
        if (! empty($appointment->phone)) {
            $lines = [
                '🏥 *' . strtoupper($siteName) . '*',
                '━━━━━━━━━━━━━━━━━━━━',
                '💊 *Digital Prescription (Rx)*',
                '',
                "Hello *{$appointment->patient_name}*,",
                '🔖 *Prescription No:* ' . ($prescription->prescription_no ?: ('RX-' . str_pad((string) $prescription->id, 4, '0', STR_PAD_LEFT))),
                "👨‍⚕️ *Doctor:* " . ($doctor?->name ?? $appointment->doctor_name),
                "🏢 *Department:* {$appointment->department}",
                '🆔 *Appointment:* #' . str_pad((string) $appointment->id, 4, '0', STR_PAD_LEFT),
                '📅 *Date:* ' . now()->format('d M Y'),
                '',
                '*Prescribed Medicines:*',
            ];

            foreach ($prescription->items as $idx => $item) {
                $details = array_filter([
                    $item->dosage,
                    $item->dose_interval,
                    $item->dose_duration,
                ]);
                $line = ($idx + 1) . '. *' . $item->medicine_name . '*';
                if (! empty($details)) {
                    $line .= ' (' . implode(' | ', $details) . ')';
                }
                if ($item->instruction) {
                    $line .= "\n   ↳ _" . $item->instruction . '_';
                }
                $lines[] = $line;
            }

            if ($prescription->notes) {
                $lines[] = '';
                $lines[] = '📝 *Doctor Notes / Advice:*';
                $lines[] = $prescription->notes;
            }

            $lines[] = '';
            $lines[] = '━━━━━━━━━━━━━━━━━━━━';
            $lines[] = "📍 {$address}";
            $lines[] = "☎️ Pharmacy / Helpline: {$phone}";
            $lines[] = '';
            $lines[] = '_Get well soon!_ 💙';

            WhatsAppService::send($appointment->phone, implode("\n", $lines));
        }

        // 2. HTML Email Prescription
        if (! empty($appointment->email) && $setting && $setting->email_enabled && $setting->mail_host && $setting->mail_username) {
            try {
                Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
                Config::set('mail.mailers.smtp.host', $setting->mail_host);
                Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
                Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);
                Config::set('mail.mailers.smtp.username', $setting->mail_username);
                Config::set('mail.mailers.smtp.password', $setting->mail_password);
                Config::set('mail.from.address', $setting->mail_from_address ?: $setting->mail_username);
                Config::set('mail.from.name', $setting->mail_from_name ?: $siteName);

                Mail::purge('smtp');

                Mail::send(
                    'emails.prescription',
                    compact('prescription', 'appointment', 'doctor', 'setting'),
                    function ($mail) use ($appointment, $siteName) {
                        $mail->to($appointment->email)
                            ->subject('Your Prescription ' . ($prescription->prescription_no ?: "#{$prescription->id}") . " - {$siteName}");
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Prescription email send failed', [
                    'prescription_id' => $prescription->id,
                    'email' => $appointment->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public static function sendStaffCredentials(Admin $staff, string $plainPassword): void
    {
        $setting = WebSetting::first();
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';
        $loginUrl = route('backoffice.login');
        $roleLabel = ucwords(str_replace('_', ' ', (string) $staff->role));

        // 1. WhatsApp notification (if phone provided & WhatsApp enabled)
        if (! empty($staff->phone)) {
            $lines = [
                '🏥 *' . strtoupper($siteName) . '*',
                '━━━━━━━━━━━━━━━━━━━━',
                '🔐 *Staff Login Credentials*',
                '',
                "Hello *{$staff->name}*,",
                'Your staff account has been created! Use the details below to log in:',
                '',
                "👤 *Role:* {$roleLabel} ({$staff->designation})",
                "🌐 *Login URL:* {$loginUrl}",
                "📧 *Email:* {$staff->email}",
                "🔑 *Password:* {$plainPassword}",
                '',
                '━━━━━━━━━━━━━━━━━━━━',
                '⚠️ _Please change your password after your first login._',
            ];

            WhatsAppService::send($staff->phone, implode("\n", $lines));
        }

        // 2. HTML Email notification (if email provided & Email enabled)
        if (! empty($staff->email) && $setting && $setting->email_enabled && $setting->mail_host && $setting->mail_username) {
            try {
                Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
                Config::set('mail.mailers.smtp.host', $setting->mail_host);
                Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
                Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);
                Config::set('mail.mailers.smtp.username', $setting->mail_username);
                Config::set('mail.mailers.smtp.password', $setting->mail_password);
                Config::set('mail.from.address', $setting->mail_from_address ?: $setting->mail_username);
                Config::set('mail.from.name', $setting->mail_from_name ?: $siteName);

                Mail::purge('smtp');

                Mail::send(
                    'emails.staff-credentials',
                    compact('staff', 'plainPassword', 'loginUrl', 'setting'),
                    function ($mail) use ($staff, $siteName) {
                        $mail->to($staff->email)
                            ->subject("Your Staff Login Credentials - {$siteName}");
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Staff credentials email failed', [
                    'admin_id' => $staff->id,
                    'email' => $staff->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    public static function sendDoctorCredentials(Doctor $doctor, string $plainPassword): void
    {
        $setting = WebSetting::first();
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';
        $loginUrl = route('doctor_portal.login');

        // 1. WhatsApp notification (if phone provided & WhatsApp enabled)
        if (! empty($doctor->phone)) {
            $lines = [
                '🏥 *' . strtoupper($siteName) . '*',
                '━━━━━━━━━━━━━━━━━━━━',
                '👨‍⚕️ *Doctor Portal Login Credentials*',
                '',
                "Hello *{$doctor->name}*,",
                'Welcome to our team! Your Doctor Portal account has been created. Use the details below to log in:',
                '',
                "🏢 *Department:* {$doctor->department}",
                "🌐 *Login URL:* {$loginUrl}",
                "📧 *Email:* " . ($doctor->email ?: 'Not provided'),
                "🔑 *Password:* {$plainPassword}",
                '',
                '━━━━━━━━━━━━━━━━━━━━',
                '⚠️ _Please change your password after your first login from Edit Profile._',
            ];

            WhatsAppService::send($doctor->phone, implode("\n", $lines));
        }

        // 2. HTML Email notification (if email provided & Email enabled)
        if (! empty($doctor->email) && $setting && $setting->email_enabled && $setting->mail_host && $setting->mail_username) {
            try {
                Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
                Config::set('mail.mailers.smtp.host', $setting->mail_host);
                Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
                Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);
                Config::set('mail.mailers.smtp.username', $setting->mail_username);
                Config::set('mail.mailers.smtp.password', $setting->mail_password);
                Config::set('mail.from.address', $setting->mail_from_address ?: $setting->mail_username);
                Config::set('mail.from.name', $setting->mail_from_name ?: $siteName);

                Mail::purge('smtp');

                Mail::send(
                    'emails.doctor-credentials',
                    compact('doctor', 'plainPassword', 'loginUrl', 'setting'),
                    function ($mail) use ($doctor, $siteName) {
                        $mail->to($doctor->email)
                            ->subject("Your Doctor Portal Login Credentials - {$siteName}");
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Doctor credentials email failed', [
                    'doctor_id' => $doctor->id,
                    'email' => $doctor->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private static function dispatch(
        Appointment $appointment,
        ?WebSetting $setting,
        string $heading,
        string $subject,
        string $emailIntro,
        string $waEmoji,
        string $waIntro,
        string $waFooterNote
    ): void {
        $siteName = $setting?->site_name ?: 'Max Cure Hospital';
        $phone = $setting?->phone ?: '9305196507';
        $address = $setting?->address ?: 'HIG 7 Ravidaspuram Gujaini Kanpur UP 208022';

        $formattedDate = $appointment->appointment_date;
        try {
            $formattedDate = Carbon::parse($appointment->appointment_date)->format('d M Y');
        } catch (\Throwable $e) {
            // keep original date string
        }

        // 1. WhatsApp notification
        if (! empty($appointment->phone)) {
            $lines = [
                '🏥 *' . strtoupper($siteName) . '*',
                '━━━━━━━━━━━━━━━━━━━━',
                "{$waEmoji} *{$heading}*",
                '',
                "Hello *{$appointment->patient_name}*,",
                $waIntro,
                '',
                "🆔 *Appointment ID:* #{$appointment->id}",
                "🏢 *Department:* {$appointment->department}",
            ];

            if ($appointment->doctor_name) {
                $lines[] = "👨‍⚕️ *Doctor:* {$appointment->doctor_name}";
            }

            $lines[] = "📅 *Date:* {$formattedDate}";

            if ($appointment->time) {
                $lines[] = "⏰ *Time Slot:* {$appointment->time}";
            }

            $lines[] = "📞 *Phone:* {$appointment->phone}";
            $lines[] = "📌 *Status:* {$appointment->status}";
            $lines[] = '';
            $lines[] = '━━━━━━━━━━━━━━━━━━━━';
            $lines[] = $waFooterNote;
            $lines[] = "📍 {$address}";
            $lines[] = "☎️ Helpline: {$phone}";
            $lines[] = '';
            $lines[] = '_Wishing you good health!_ 💙';

            WhatsAppService::send($appointment->phone, implode("\n", $lines));
        }

        // 2. HTML Email notification
        if (! empty($appointment->email) && $setting && $setting->email_enabled && $setting->mail_host && $setting->mail_username) {
            try {
                Config::set('mail.default', $setting->mail_mailer ?: 'smtp');
                Config::set('mail.mailers.smtp.host', $setting->mail_host);
                Config::set('mail.mailers.smtp.port', (int) ($setting->mail_port ?: 587));
                Config::set('mail.mailers.smtp.encryption', $setting->mail_encryption ?: null);
                Config::set('mail.mailers.smtp.username', $setting->mail_username);
                Config::set('mail.mailers.smtp.password', $setting->mail_password);
                Config::set('mail.from.address', $setting->mail_from_address ?: $setting->mail_username);
                Config::set('mail.from.name', $setting->mail_from_name ?: $siteName);

                Mail::purge('smtp');

                Mail::send(
                    'emails.appointment-confirmation',
                    [
                        'appointment' => $appointment,
                        'setting' => $setting,
                        'heading' => $heading,
                        'intro' => $emailIntro,
                    ],
                    function ($mail) use ($appointment, $subject) {
                        $mail->to($appointment->email)->subject($subject);
                    }
                );
            } catch (\Throwable $e) {
                Log::error('Appointment email send failed', [
                    'appointment_id' => $appointment->id,
                    'email' => $appointment->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }
}
