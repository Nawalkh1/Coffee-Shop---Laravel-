<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Store a newly created contact message.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        $contactMessage = ContactMessage::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully. We\'ll get back to you soon!',
            'data' => $contactMessage
        ], 201);
    }

    /**
     * Subscribe to newsletter.
     */
    public function subscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        try {
            $subscriber = NewsletterSubscriber::subscribe($validated['email']);

            return response()->json([
                'success' => true,
                'message' => 'Successfully subscribed to our newsletter!',
                'data' => $subscriber
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to subscribe: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unsubscribe from newsletter.
     */
    public function unsubscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        $subscriber = NewsletterSubscriber::where('email', $validated['email'])->first();

        if (!$subscriber) {
            return response()->json([
                'success' => false,
                'message' => 'Email not found in our subscribers list'
            ], 404);
        }

        $subscriber->unsubscribe();

        return response()->json([
            'success' => true,
            'message' => 'Successfully unsubscribed from our newsletter'
        ]);
    }

    /**
     * Display a listing of contact messages (admin only).
     */
    public function index(Request $request): JsonResponse
    {
        $query = ContactMessage::query();

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by name, email, or subject
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $messages = $query->orderBy('created_at', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Display the specified contact message.
     */
    public function show(ContactMessage $contactMessage): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $contactMessage
        ]);
    }

    /**
     * Mark a contact message as read.
     */
    public function markAsRead(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read',
            'data' => $contactMessage
        ]);
    }

    /**
     * Mark a contact message as replied.
     */
    public function markAsReplied(ContactMessage $contactMessage): JsonResponse
    {
        $contactMessage->markAsReplied();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as replied',
            'data' => $contactMessage
        ]);
    }

    /**
     * Add admin notes to a contact message.
     */
    public function addNotes(Request $request, ContactMessage $contactMessage): JsonResponse
    {
        $validated = $request->validate([
            'admin_notes' => 'required|string'
        ]);

        $contactMessage->update([
            'admin_notes' => $validated['admin_notes']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notes added successfully',
            'data' => $contactMessage
        ]);
    }

    /**
     * Get contact message statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_messages' => ContactMessage::count(),
            'unread_messages' => ContactMessage::unread()->count(),
            'read_messages' => ContactMessage::read()->count(),
            'replied_messages' => ContactMessage::replied()->count(),
            'today_messages' => ContactMessage::whereDate('created_at', today())->count(),
            'monthly_messages' => ContactMessage::whereMonth('created_at', now()->month)->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get newsletter subscriber statistics.
     */
    public function newsletterStats(): JsonResponse
    {
        $stats = [
            'total_subscribers' => NewsletterSubscriber::count(),
            'active_subscribers' => NewsletterSubscriber::active()->count(),
            'inactive_subscribers' => NewsletterSubscriber::inactive()->count(),
            'new_this_month' => NewsletterSubscriber::whereMonth('subscribed_at', now()->month)->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
