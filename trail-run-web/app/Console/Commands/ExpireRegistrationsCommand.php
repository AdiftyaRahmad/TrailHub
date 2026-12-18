<?php

namespace App\Console\Commands;

use App\Models\EventCategory;
use App\Models\Registration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireRegistrationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'registrations:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending registrations that passed their payment deadline and release reserved quota.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $expiredCount = 0;

        $expiredRegistrations = Registration::where('status', 'pending')
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->get();

        foreach ($expiredRegistrations as $registration) {
            DB::transaction(function () use ($registration, &$expiredCount) {
                // Re-verify status with lock
                $reg = Registration::where('id', $registration->id)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->first();

                if ($reg && $reg->payment_deadline && $reg->payment_deadline->isPast()) {
                    $reg->update(['status' => 'expired']);

                    $category = EventCategory::where('id', $reg->event_category_id)
                        ->lockForUpdate()
                        ->first();

                    if ($category) {
                        $category->increment('kuota_tersedia');
                    }

                    $expiredCount++;
                }
            });
        }

        $this->info("Successfully expired {$expiredCount} pending registration(s) and released quota.");

        return Command::SUCCESS;
    }
}
