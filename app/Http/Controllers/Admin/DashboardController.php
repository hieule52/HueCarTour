<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Tour;
use App\Models\Vehicle;
use App\Services\ContactService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly ContactService $contactService) {}

    public function index(): View
    {
        $stats = [
            'vehicles' => Vehicle::count(),
            'tours' => Tour::count(),
            'blog_posts' => BlogPost::where('is_published', true)->count(),
            'unread_messages' => $this->contactService->getUnreadCount(),
        ];

        $recentMessages = $this->contactService->getRecent(5);

        return view('admin.dashboard.index', compact('stats', 'recentMessages'));
    }
}
