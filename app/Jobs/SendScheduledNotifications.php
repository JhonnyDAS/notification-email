<?php


namespace App\Jobs;

use Illuminate\Foundation\Queue\Queueable;

class SendScheduledNotifications
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $clients = \App\Models\Client::whereDate('scheduled_date', now()->toDateString())
            ->whereNull('notified_at')
            ->get();

        foreach ($clients as $client) {
            \Illuminate\Support\Facades\Mail::to($client->email)->send(new \App\Mail\NotificationEmail($client));
            $client->update(['notified_at' => now()]);
        }
    }
}
