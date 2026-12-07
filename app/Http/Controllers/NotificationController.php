<?php

namespace App\Http\Controllers;

use App\Services\NotificationService;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct(private readonly NotificationService $notifications)
    {
    }

    public function index(): View
    {
        return view('notifications.index', [
            'notifications' => $this->notifications->all(),
            'unreadCount' => $this->notifications->unreadCount(),
        ]);
    }
}
