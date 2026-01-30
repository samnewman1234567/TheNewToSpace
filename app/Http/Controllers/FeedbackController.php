<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{


    public function index()
    {
        return view('feedbackD');
    }



    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|string',
            'message' => 'nullable|string'
        ]);

        Feedback::create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'message' => $request->message,
        ]);

        return response()->json(['success' => true]);
    }
}
