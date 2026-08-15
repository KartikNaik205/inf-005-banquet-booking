<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    /**
     * Create a notification for a specific user.
     */
    public function send(
        User $user,
        string $type,
        string $title,
        string $message,
        ?array $data = null
    ): Notification {
        return $user->notifications()->create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }

    /**
     * Create a notification for the currently
     * authenticated user.
     */
    public function sendToCurrentUser(
        string $type,
        string $title,
        string $message,
        ?array $data = null
    ): ?Notification {
        $user = auth()->user();

        if (!$user) {
            return null;
        }

        return $this->send(
            $user,
            $type,
            $title,
            $message,
            $data
        );
    }
}