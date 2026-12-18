<?php

namespace App\Jobs;

use App\Mail\RegistrationPendingMail;
use App\Models\Registration;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendRegistrationPendingEmailJob implements ShouldQueue
{
    use Queueable;

    public int $registrationId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $registrationId)
    {
        $this->registrationId = $registrationId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $registration = Registration::with(['user', 'eventCategory.event', 'participant'])
            ->find($this->registrationId);

        if (!$registration || !$registration->user || !$registration->user->email) {
            Log::warning("SendRegistrationPendingEmailJob: Registration #{$this->registrationId} or user email not found.");
            return;
        }

        try {
            Mail::to($registration->user->email)->send(new RegistrationPendingMail($registration));
            Log::info("SendRegistrationPendingEmailJob: Registration pending email sent to {$registration->user->email} for registration #{$registration->id}");
        } catch (\Exception $e) {
            Log::error("SendRegistrationPendingEmailJob Exception for registration #{$this->registrationId}: " . $e->getMessage());
        }
    }
}
