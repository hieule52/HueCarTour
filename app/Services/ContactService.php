<?php

namespace App\Services;

use App\Models\ContactMessage;
use App\Http\Requests\ContactFormRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    public function store(array $data, Request $request): ContactMessage
    {
        $message = ContactMessage::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'locale' => app()->getLocale(),
            'service_type' => $data['service_type'] ?? 'general',
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Log the contact submission
        Log::info('New contact message', [
            'id' => $message->id,
            'name' => $message->name,
            'phone' => $message->phone,
            'service_type' => $message->service_type,
        ]);

        return $message;
    }

    public function getUnreadCount(): int
    {
        return ContactMessage::unread()->count();
    }

    public function getRecent(int $limit = 10)
    {
        return ContactMessage::recent()->limit($limit)->get();
    }
}
