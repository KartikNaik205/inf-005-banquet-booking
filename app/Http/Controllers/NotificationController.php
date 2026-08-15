<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Notification service.
     */
    protected NotificationService $notificationService;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        NotificationService $notificationService
    ) {
        $this->notificationService = $notificationService;
    }

    /**
     * Display the notification center.
     */
    public function index(): View
    {
        $user = auth()->user();

        $notifications = $user
            ->notifications()
            ->latest()
            ->paginate(10);

        $unreadCount = $user
            ->notifications()
            ->whereNull('read_at')
            ->count();

        return view(
            'notifications.index',
            compact('notifications', 'unreadCount')
        );
    }

    /**
     * Test the notification system.
     */
    public function test(): RedirectResponse
    {
        $this->notificationService->sendToCurrentUser(
            'system_test',
            'Notification Test',
            'The notification system is working correctly.',
            [
                'source' => 'notification_test',
            ]
        );

        return redirect()
            ->route('notifications.index')
            ->with(
                'success',
                'Test notification created successfully.'
            );
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead(
        Notification $notification
    ): RedirectResponse {
        $this->authorizeNotification($notification);

        $notification->update([
            'read_at' => now(),
        ]);

        return back()->with(
            'success',
            'Notification marked as read.'
        );
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(): RedirectResponse
    {
        auth()->user()
            ->notifications()
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'All notifications marked as read.'
        );
    }

    /**
     * Delete a notification.
     */
    public function destroy(
        Notification $notification
    ): RedirectResponse {
        $this->authorizeNotification($notification);

        $notification->delete();

        return back()->with(
            'success',
            'Notification deleted successfully.'
        );
    }

    /**
     * Ensure the notification belongs to the
     * authenticated user.
     */
    private function authorizeNotification(
        Notification $notification
    ): void {
        abort_unless(
            $notification->user_id === auth()->id(),
            403
        );
    }
}