<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAllRead(): \Illuminate\Http\RedirectResponse
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    }
}
