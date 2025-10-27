<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailSubscriber;
use Illuminate\Http\Request;



class EmailSubscriberController extends Controller
{
   public function index()
    {
        return response()->json(EmailSubscriber::latest()->get());
    }

    // 🟢 إضافة إيميل جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:email_subscribers,email',
        ]);

        $subscriber = EmailSubscriber::create($validated);

        return response()->json([
            'message' => 'Email subscribed successfully ✅',
            'data' => $subscriber
        ]);
    }

    // 🟢 حذف إيميل
    public function destroy($id)
    {
        $subscriber = EmailSubscriber::find($id);

        if (!$subscriber) {
            return response()->json(['message' => 'Subscriber not found'], 404);
        }

        $subscriber->delete();

        return response()->json(['message' => 'Subscriber deleted successfully ✅']);
    }

    
}
