<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function __construct(private readonly ContactService $contactService) {}

    public function index(): View
    {
        $messages = ContactMessage::recent()->paginate(20);
        $unreadCount = $this->contactService->getUnreadCount();
        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message): View
    {
        if (!$message->is_read) $message->markAsRead();
        return view('admin.messages.show', compact('message'));
    }

    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->markAsRead();
        return back()->with('success', 'Đã đánh dấu là đã đọc.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Đã xóa tin nhắn.');
    }
}
