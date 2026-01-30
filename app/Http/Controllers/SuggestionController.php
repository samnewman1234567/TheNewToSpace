<?php

namespace App\Http\Controllers;

use App\Models\SuggestionSuppress;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function ignore(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id'
        ]);

        SuggestionSuppress::firstOrCreate([
            'user_id' => auth()->id(),
            'suggested_user_id' => $request->user_id
        ]);

        return response()->json(['success' => true]);
    }
}
