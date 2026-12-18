<?php

namespace App\Jobs;

use App\Mail\ETicketMail;
use App\Models\Registration;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendETicketEmailJob implements ShouldQueue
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
        $registration = Registration::with(['user', 'eventCategory.event', 'participant', 'ticket'])
            ->find($this->registrationId);

        if (!$registration || !$registration->user || !$registration->user->email) {
            Log::warning("SendETicketEmailJob: Registration #{$this->registrationId} or user email not found.");
            return;
        }

        try {
            Mail::to($registration->user->email)->send(new ETicketMail($registration));
            Log::info("SendETicketEmailJob: E-Ticket sent successfully to {$registration->user->email} for registration #{$registration->id}");
        } catch (\Exception $e) {
            Log::error("SendETicketEmailJob Exception for registration #{$this->registrationId}: " . $e->getMessage());
        }
    }
}
