<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Popup;
use App\Models\Subscriber;

class PopupController extends Controller
{
    // Endpoint لإرجاع إعدادات popup
    public function getPopup($site_id)
    {
        $popup = Popup::where('site_id', $site_id)->first();
        if (!$popup) {
            return response()->json(['error' => 'Popup not found'], 404);
        }
        return response()->json($popup);
    }

    // Endpoint لحفظ subscriber
    public function subscribe(Request $request)
    {
        $request->validate([
            'site_id' => 'required|exists:popups,site_id',
            'email' => 'required|email|unique:subscribers,email',
            'page_url' => 'nullable|string',
        ]);

        $subscriber = Subscriber::create([
            'popup_site_id' => $request->site_id,
            'email' => $request->email,
            'page_url' => $request->page_url,
        ]);

        return response()->json(['message' => 'Subscribed successfully']);
    }
}
