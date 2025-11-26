<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\BookAssignment;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Subscribe to push notifications
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'endpoint' => 'required|string',
            'keys.p256dh' => 'required|string',
            'keys.auth' => 'required|string',
        ]);

        // Store subscription in session or database
        // For demo purposes, we'll store in session
        session(['push_subscription' => $request->all()]);

        return response()->json([
            'success' => true,
            'message' => 'Successfully subscribed to notifications'
        ]);
    }

    /**
     * Send test notification
     */
    public function sendTest(Request $request)
    {
        $subscription = session('push_subscription');
        
        if (!$subscription) {
            return response()->json([
                'success' => false,
                'message' => 'No subscription found'
            ], 400);
        }

        $payload = json_encode([
            'title' => '📚 Library Management',
            'body' => 'Test notification - Your PWA is working perfectly!',
            'icon' => '/icons/icon-192x192.png',
            'badge' => '/icons/icon-72x72.png',
            'data' => [
                'url' => '/dashboard',
                'type' => 'test'
            ]
        ]);

        // In a real application, you would use a service like Firebase Cloud Messaging
        // or implement Web Push Protocol with libraries like web-push
        Log::info('Push notification would be sent', [
            'subscription' => $subscription,
            'payload' => $payload
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Test notification sent (check browser console for details)'
        ]);
    }

    /**
     * Check for due books and send notifications
     */
    public function checkDueBooks()
    {
        $tomorrow = Carbon::tomorrow();
        $today = Carbon::today();
        
        // Get books due tomorrow
        $dueTomorrow = BookAssignment::whereNull('returned_date')
            ->whereDate('due_date', $tomorrow)
            ->with(['book', 'student'])
            ->get();

        // Get overdue books
        $overdue = BookAssignment::whereNull('returned_date')
            ->whereDate('due_date', '<', $today)
            ->with(['book', 'student'])
            ->get();

        $notifications = [];

        // Create notifications for books due tomorrow
        foreach ($dueTomorrow as $assignment) {
            $notifications[] = [
                'title' => '📚 Book Due Tomorrow',
                'body' => "'{$assignment->book->title}' borrowed by {$assignment->student->name} is due tomorrow",
                'type' => 'due_tomorrow',
                'assignment_id' => $assignment->id
            ];
        }

        // Create notifications for overdue books
        foreach ($overdue as $assignment) {
            $daysOverdue = Carbon::parse($assignment->due_date)->diffInDays($today);
            $notifications[] = [
                'title' => '⚠️ Overdue Book',
                'body' => "'{$assignment->book->title}' borrowed by {$assignment->student->name} is {$daysOverdue} days overdue",
                'type' => 'overdue',
                'assignment_id' => $assignment->id
            ];
        }

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'due_tomorrow_count' => $dueTomorrow->count(),
            'overdue_count' => $overdue->count()
        ]);
    }

    /**
     * Get notification settings
     */
    public function getSettings()
    {
        return response()->json([
            'notifications_enabled' => session('notifications_enabled', false),
            'due_date_reminders' => session('due_date_reminders', true),
            'overdue_alerts' => session('overdue_alerts', true),
            'daily_summary' => session('daily_summary', false)
        ]);
    }

    /**
     * Update notification settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'notifications_enabled' => 'boolean',
            'due_date_reminders' => 'boolean',
            'overdue_alerts' => 'boolean',
            'daily_summary' => 'boolean'
        ]);

        session([
            'notifications_enabled' => $request->notifications_enabled ?? false,
            'due_date_reminders' => $request->due_date_reminders ?? true,
            'overdue_alerts' => $request->overdue_alerts ?? true,
            'daily_summary' => $request->daily_summary ?? false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification settings updated successfully'
        ]);
    }
}