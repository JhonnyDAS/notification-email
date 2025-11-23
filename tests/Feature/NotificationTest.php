<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;


use App\Models\Client;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendScheduledNotifications;
use App\Mail\NotificationEmail;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_job_sends_email_to_scheduled_clients()
    {
        Mail::fake();

        $client = Client::factory()->create([
            'scheduled_date' => now()->toDateString(),
            'email' => 'test@example.com',
        ]);

        $otherClient = Client::factory()->create([
            'scheduled_date' => now()->addDay()->toDateString(),
            'email' => 'other@example.com',
        ]);

        (new SendScheduledNotifications)->handle();

        Mail::assertSent(NotificationEmail::class, function ($mail) use ($client) {
            return $mail->hasTo($client->email) && $mail->client->id === $client->id;
        });

        Mail::assertNotSent(NotificationEmail::class, function ($mail) use ($otherClient) {
            return $mail->hasTo($otherClient->email);
        });
    }
}
