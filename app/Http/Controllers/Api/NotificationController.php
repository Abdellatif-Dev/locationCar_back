<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // جلب الإشعارات الأخيرة (مثلا آخر 20)
    public function index()
    {
        return Notification::latest()->take(20)->get();
    }

    // ماركي الإشعار كأنه مقري
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->markAsRead();
        return response()->json(['message' => 'Marqué comme lu']);
    }
}