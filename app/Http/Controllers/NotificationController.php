<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function open(Request $request, int $notification): RedirectResponse
    {
        $item = UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($notification);

        $item->update(['read_at' => $item->read_at ?? now()]);

        return redirect()->to($item->url);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        UserNotification::query()
            ->where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back();
    }
}
