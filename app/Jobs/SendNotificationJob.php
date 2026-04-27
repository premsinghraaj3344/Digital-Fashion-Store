<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;

    public function __construct(
        private int $userId,
        private string $type,
        private string $title,
        private string $body,
        private array $data = [],
    ) {}

    public function handle(): void
    {
        $user = User::find($this->userId);
        if (!$user) return;

        // Store in-app notification
        Notification::create([
            'user_id' => $this->userId,
            'type'    => $this->type,
            'title'   => $this->title,
            'body'    => $this->body,
            'data'    => $this->data,
        ]);

        // Push notification via FCM if token exists
        if ($user->fcm_token) {
            $this->sendFcmNotification($user->fcm_token);
        }
    }

    private function sendFcmNotification(string $token): void
    {
        // FCM integration placeholder
        // In production: use Google Firebase Admin SDK or HTTP v1 API
        Log::info("FCM notification sent to token: {$token}", [
            'title' => $this->title,
            'body'  => $this->body,
        ]);
    }
}
