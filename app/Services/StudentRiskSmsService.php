<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class StudentRiskSmsService
{
    public function sendWarning(Student $student, string $message): bool
    {
        $phone = trim((string) $student->phone);

        if ($phone === '') {
            $student->update(['risk_sms_status' => 'Phone missing']);

            return false;
        }

        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.from');

        if (!$sid || !$token || !$from) {
            Log::warning('Prototype SMS warning generated, Twilio credentials are not configured.', [
                'student_id' => $student->id,
                'student_number' => $student->student_number,
                'phone' => $phone,
                'message' => $message,
            ]);

            $student->update(['risk_sms_status' => 'Prototype warning logged']);

            return true;
        }

        $response = Http::asForm()
            ->withBasicAuth($sid, $token)
            ->post("https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json", [
                'To' => $phone,
                'From' => $from,
                'Body' => $message,
            ]);

        if ($response->successful()) {
            $student->update([
                'risk_sms_sent_at' => now(),
                'risk_sms_status' => 'SMS sent',
            ]);

            return true;
        }

        Log::error('Twilio SMS warning failed.', [
            'student_id' => $student->id,
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        $student->update(['risk_sms_status' => 'SMS failed']);

        return false;
    }
}
